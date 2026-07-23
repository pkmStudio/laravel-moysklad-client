<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\CurrenciesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\DTOs\CurrencyDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\DTOs\CurrencyListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\Filters\CurrencyFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new CurrenciesApi($this->client);
});

it('gets currencies using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/currency', [
        'rows' => [['id' => 'cur-1', 'name' => 'руб', 'isoCode' => 'RUB']],
    ]);

    $result = $this->api->getCurrencies(
        filter: CurrencyFilter::make()->isoCode('RUB')->archived(false),
    );

    expect($result)->toBeInstanceOf(CurrencyListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(CurrencyDto::class);
    expect($result->rows->all()[0]->isoCode)->toBe('RUB');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/currency',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'isoCode=RUB;archived=false'],
    ]);
});

it('hydrates the currency dto shape without losing unknown fields', function () {
    $currency = CurrencyDto::fromArray([
        'name' => 'руб',
        'fullName' => 'Российский рубль',
        'code' => '643',
        'isoCode' => 'RUB',
        'rate' => 1,
        'majorUnit' => ['s1' => 'рубль'],
        'unknownField' => 'kept',
    ]);

    expect($currency->fullName)->toBe('Российский рубль');
    expect($currency->rate)->toBe(1.0);
    expect($currency->majorUnit['s1'])->toBe('рубль');
    expect($currency->toArray()['unknownField'])->toBe('kept');
});

it('supports currency crud routes', function () {
    $this->client->willRespond('GET', 'entity/currency/cur-1', ['id' => 'cur-1', 'isoCode' => 'RUB']);
    $this->client->willRespond('POST', 'entity/currency', ['id' => 'cur-1', 'isoCode' => 'RUB']);
    $this->client->willRespond('PUT', 'entity/currency/cur-1', ['id' => 'cur-1', 'archived' => true]);

    $found = $this->api->getCurrencyById('cur-1');
    $created = $this->api->createCurrency(new CurrencyDto(name: 'руб', code: '643', isoCode: 'RUB', rate: 1));
    $updated = $this->api->updateCurrency('cur-1', new CurrencyDto(archived: true));
    $this->api->deleteCurrency('cur-1');

    expect($found)->toBeInstanceOf(CurrencyDto::class);
    expect($created->isoCode)->toBe('RUB');
    expect($updated->archived)->toBeTrue();
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/currency/cur-1', 'payload' => []],
        [
            'method' => 'POST',
            'uri' => 'entity/currency',
            'payload' => ['name' => 'руб', 'code' => '643', 'isoCode' => 'RUB', 'rate' => 1.0],
        ],
        ['method' => 'PUT', 'uri' => 'entity/currency/cur-1', 'payload' => ['archived' => true]],
        ['method' => 'DELETE', 'uri' => 'entity/currency/cur-1', 'payload' => []],
    ]);
});

it('supports currency batch routes', function () {
    $this->client->willRespond('POST', 'entity/currency/batch', [
        ['id' => 'cur-1', 'isoCode' => 'RUB'],
    ]);
    $this->client->willRespond('POST', 'entity/currency/delete', [
        ['meta' => ['href' => 'https://example.test/cur-1', 'type' => 'currency']],
    ]);

    $created = $this->api->createCurrenciesBatch(new MoySkladDtoCollection([
        new CurrencyDto(name: 'руб', code: '643', isoCode: 'RUB'),
    ]));
    $deleted = $this->api->deleteCurrenciesBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/cur-1', type: 'currency')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(CurrencyDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('exposes currencies api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->currenciesApi())->toBeInstanceOf(CurrenciesApi::class);
});
