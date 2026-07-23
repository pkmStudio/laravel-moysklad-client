<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\Contracts\DiscountsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DiscountsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\AccumulationDiscountDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\DiscountDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\DiscountListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\PersonalDiscountDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\SpecialPriceDiscountDto;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new DiscountsApi($this->client);
});

it('gets discounts as a mixed discount list', function () {
    $this->client->willRespond('GET', 'entity/discount', [
        'rows' => [[
            'meta' => ['href' => 'https://example.test/personaldiscount-1', 'type' => 'personaldiscount'],
            'id' => 'discount-1',
            'name' => 'Персональная',
            'active' => true,
            'allProducts' => true,
            'agentTags' => ['vip'],
        ]],
    ]);

    $result = $this->api->getDiscounts(limit: 50, offset: 10, expand: 'assortment');

    expect($result)->toBeInstanceOf(DiscountListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(DiscountDto::class);
    expect($result->rows->all()[0]->agentTags)->toBe(['vip']);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/discount',
        'payload' => ['limit' => 50, 'offset' => 10, 'expand' => 'assortment'],
    ]);
});

it('hydrates discount subtype fields without losing unknown fields', function () {
    $discount = DiscountDto::fromArray([
        'meta' => ['href' => 'https://example.test/specialpricediscount-1', 'type' => 'specialpricediscount'],
        'id' => 'discount-1',
        'accountId' => 'account-1',
        'name' => 'Спеццена',
        'active' => true,
        'allAgents' => false,
        'agentTags' => ['vip', 2026],
        'allProducts' => false,
        'assortment' => [['meta' => ['href' => 'https://example.test/product-1', 'type' => 'product']]],
        'productFolders' => [['meta' => ['href' => 'https://example.test/folder-1', 'type' => 'productfolder']]],
        'levels' => [['amount' => 10000, 'discount' => 10]],
        'usePriceType' => true,
        'discount' => 5,
        'specialPrice' => ['value' => 1500, 'priceType' => ['meta' => ['type' => 'pricetype']]],
        'unknownField' => 'kept',
    ]);

    expect($discount->meta)->toBeInstanceOf(MetaDto::class);
    expect($discount->agentTags)->toBe(['vip', '2026']);
    expect($discount->specialPrice['value'])->toBe(1500);
    expect($discount->toArray()['unknownField'])->toBe('kept');
});

it('updates discount rounding by id', function () {
    $this->client->willRespond('PUT', 'entity/discount/discount-1', [
        'id' => 'discount-1',
        'name' => 'Округление копеек',
        'active' => true,
    ]);

    $updated = $this->api->updateDiscountRoundingById('discount-1', new DiscountDto(active: true));

    expect($updated)->toBeInstanceOf(DiscountDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'PUT',
        'uri' => 'entity/discount/discount-1',
        'payload' => ['active' => true],
    ]);
});

it('supports personal discount routes', function () {
    $this->client->willRespond('POST', 'entity/personaldiscount', ['id' => 'personal-1', 'name' => 'Персональная']);
    $this->client->willRespond('GET', 'entity/personaldiscount/personal-1', ['id' => 'personal-1', 'name' => 'Персональная']);
    $this->client->willRespond('PUT', 'entity/personaldiscount/personal-1', ['id' => 'personal-1', 'active' => false]);

    $created = $this->api->createPersonalDiscount(new PersonalDiscountDto(
        name: 'Персональная',
        active: true,
        allAgents: true,
        allProducts: true,
    ));
    $found = $this->api->getPersonalDiscountById('personal-1');
    $updated = $this->api->updatePersonalDiscount('personal-1', new PersonalDiscountDto(active: false));
    $this->api->deletePersonalDiscount('personal-1');

    expect($created)->toBeInstanceOf(PersonalDiscountDto::class);
    expect($found->name)->toBe('Персональная');
    expect($updated->active)->toBeFalse();
    expect($this->client->calls)->toBe([
        ['method' => 'POST', 'uri' => 'entity/personaldiscount', 'payload' => [
            'name' => 'Персональная',
            'active' => true,
            'allAgents' => true,
            'allProducts' => true,
        ]],
        ['method' => 'GET', 'uri' => 'entity/personaldiscount/personal-1', 'payload' => []],
        ['method' => 'PUT', 'uri' => 'entity/personaldiscount/personal-1', 'payload' => ['active' => false]],
        ['method' => 'DELETE', 'uri' => 'entity/personaldiscount/personal-1', 'payload' => []],
    ]);
});

it('supports accumulation discount routes', function () {
    $this->client->willRespond('POST', 'entity/accumulationdiscount', ['id' => 'accumulation-1', 'levels' => [['amount' => 10000, 'discount' => 10]]]);
    $this->client->willRespond('GET', 'entity/accumulationdiscount/accumulation-1', ['id' => 'accumulation-1', 'name' => 'Накопительная']);
    $this->client->willRespond('PUT', 'entity/accumulationdiscount/accumulation-1', ['id' => 'accumulation-1', 'active' => false]);

    $created = $this->api->createAccumulationDiscount(new AccumulationDiscountDto(
        name: 'Накопительная',
        active: true,
        allAgents: true,
        allProducts: false,
        levels: [['amount' => 10000, 'discount' => 10]],
    ));
    $found = $this->api->getAccumulationDiscountById('accumulation-1');
    $updated = $this->api->updateAccumulationDiscount('accumulation-1', new AccumulationDiscountDto(active: false));
    $this->api->deleteAccumulationDiscount('accumulation-1');

    expect($created)->toBeInstanceOf(AccumulationDiscountDto::class);
    expect($created->levels[0]['amount'])->toBe(10000);
    expect($found->name)->toBe('Накопительная');
    expect($updated->active)->toBeFalse();
});

it('supports special price discount routes', function () {
    $this->client->willRespond('POST', 'entity/specialpricediscount', ['id' => 'special-1', 'discount' => 5]);
    $this->client->willRespond('GET', 'entity/specialpricediscount/special-1', ['id' => 'special-1', 'name' => 'Спеццена']);
    $this->client->willRespond('PUT', 'entity/specialpricediscount/special-1', ['id' => 'special-1', 'usePriceType' => true]);

    $created = $this->api->createSpecialPriceDiscount(new SpecialPriceDiscountDto(
        name: 'Спеццена',
        active: true,
        allAgents: true,
        allProducts: false,
        discount: 5,
    ));
    $found = $this->api->getSpecialPriceDiscountById('special-1');
    $updated = $this->api->updateSpecialPriceDiscount('special-1', new SpecialPriceDiscountDto(
        usePriceType: true,
        specialPrice: ['value' => 1500, 'priceType' => ['meta' => ['type' => 'pricetype']]],
    ));
    $this->api->deleteSpecialPriceDiscount('special-1');

    expect($created)->toBeInstanceOf(SpecialPriceDiscountDto::class);
    expect($created->discount)->toBe(5.0);
    expect($found->name)->toBe('Спеццена');
    expect($updated->usePriceType)->toBeTrue();
});

it('exposes discounts api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->discountsApi())->toBeInstanceOf(DiscountsApi::class);
    expect($sdk->discountsApi())->toBeInstanceOf(DiscountsApiInterface::class);
});
