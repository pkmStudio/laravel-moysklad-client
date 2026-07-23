<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\PriceTypes\Contracts\PriceTypesApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\PriceTypes\DTOs\PriceTypeDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\PriceTypes\PriceTypesApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new PriceTypesApi($this->client);
});

it('gets price types as a dto collection', function () {
    $this->client->willRespond('GET', 'context/companysettings/pricetype', [
        ['id' => 'price-type-1', 'name' => 'Цена продажи', 'externalCode' => 'sale'],
    ]);

    $result = $this->api->getPriceTypes();

    expect($result)->toBeInstanceOf(MoySkladDtoCollection::class);
    expect($result->all()[0])->toBeInstanceOf(PriceTypeDto::class);
    expect($result->all()[0]->name)->toBe('Цена продажи');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'context/companysettings/pricetype',
        'payload' => [],
    ]);
});

it('hydrates the price type dto shape without losing unknown fields', function () {
    $priceType = PriceTypeDto::fromArray([
        'meta' => ['href' => 'https://example.test/pricetype-1', 'type' => 'pricetype'],
        'id' => 'price-type-1',
        'name' => 'Цена продажи',
        'externalCode' => 'sale',
        'unknownField' => 'kept',
    ]);

    expect($priceType->meta)->toBeInstanceOf(MetaDto::class);
    expect($priceType->name)->toBe('Цена продажи');
    expect($priceType->externalCode)->toBe('sale');
    expect($priceType->toArray()['unknownField'])->toBe('kept');
});

it('supports price type read and batch routes', function () {
    $this->client->willRespond('GET', 'context/companysettings/pricetype/default', [
        'id' => 'price-type-default',
        'name' => 'Цена продажи',
    ]);
    $this->client->willRespond('GET', 'context/companysettings/pricetype/price-type-1', [
        'id' => 'price-type-1',
        'name' => 'Цена для друзей',
    ]);
    $this->client->willRespond('POST', 'context/companysettings/pricetype', [
        ['id' => 'price-type-2', 'name' => 'Оптовая цена'],
    ]);

    $default = $this->api->getDefaultPriceType();
    $found = $this->api->getPriceTypeById('price-type-1');
    $created = $this->api->createPriceTypesBatch(new MoySkladDtoCollection([
        new PriceTypeDto(name: 'Оптовая цена', externalCode: 'wholesale'),
    ]));

    expect($default)->toBeInstanceOf(PriceTypeDto::class);
    expect($found->name)->toBe('Цена для друзей');
    expect($created->all()[0])->toBeInstanceOf(PriceTypeDto::class);
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'context/companysettings/pricetype/default', 'payload' => []],
        ['method' => 'GET', 'uri' => 'context/companysettings/pricetype/price-type-1', 'payload' => []],
        [
            'method' => 'POST',
            'uri' => 'context/companysettings/pricetype',
            'payload' => [['name' => 'Оптовая цена', 'externalCode' => 'wholesale']],
        ],
    ]);
});

it('exposes price types api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->priceTypesApi())->toBeInstanceOf(PriceTypesApi::class);
    expect($sdk->priceTypesApi())->toBeInstanceOf(PriceTypesApiInterface::class);
});
