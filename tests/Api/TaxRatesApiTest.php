<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\Contracts\TaxRatesApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\DTOs\TaxRateDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\DTOs\TaxRateListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\Filters\TaxRateFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\TaxRatesApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new TaxRatesApi($this->client);
});

it('gets tax rates using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/taxrate', [
        'rows' => [[
            'id' => 'taxrate-1',
            'rate' => 20.0,
            'shared' => true,
            'archived' => false,
        ]],
    ]);

    $result = $this->api->getTaxRates(
        filter: TaxRateFilter::make()->rate(20)->shared(true),
    );

    expect($result)->toBeInstanceOf(TaxRateListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(TaxRateDto::class);
    expect($result->rows->all()[0]->rate)->toBe(20.0);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/taxrate',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'rate=20;shared=true'],
    ]);
});

it('hydrates the tax rate dto shape without losing unknown fields', function () {
    $taxRate = TaxRateDto::fromArray([
        'meta' => ['href' => 'https://example.test/taxrate-1', 'type' => 'taxrate'],
        'id' => 'taxrate-1',
        'accountId' => 'account-1',
        'owner' => ['meta' => ['href' => 'https://example.test/employee-1', 'type' => 'employee']],
        'shared' => true,
        'group' => ['meta' => ['href' => 'https://example.test/group-1', 'type' => 'group']],
        'updated' => '2026-07-23 12:00:00.000',
        'rate' => 33,
        'archived' => false,
        'comment' => 'Ставка',
        'externalCode' => 'taxRate123',
    ]);

    expect($taxRate->meta)->toBeInstanceOf(MetaDto::class);
    expect($taxRate->rate)->toBe(33.0);
    expect($taxRate->owner['meta']['type'])->toBe('employee');
    expect($taxRate->toArray()['externalCode'])->toBe('taxRate123');
});

it('supports tax rate crud routes', function () {
    $this->client->willRespond('POST', 'entity/taxrate', ['id' => 'taxrate-1', 'rate' => 20.0]);
    $this->client->willRespond('GET', 'entity/taxrate/taxrate-1', ['id' => 'taxrate-1', 'rate' => 20.0]);
    $this->client->willRespond('PUT', 'entity/taxrate/taxrate-1', ['id' => 'taxrate-1', 'archived' => true]);

    $created = $this->api->createTaxRate(new TaxRateDto(rate: 20.0, comment: 'НДС 20'));
    $found = $this->api->getTaxRateById('taxrate-1');
    $updated = $this->api->updateTaxRate('taxrate-1', new TaxRateDto(archived: true));
    $this->api->deleteTaxRate('taxrate-1');

    expect($created)->toBeInstanceOf(TaxRateDto::class);
    expect($found->rate)->toBe(20.0);
    expect($updated->archived)->toBeTrue();
    expect($this->client->calls)->toBe([
        ['method' => 'POST', 'uri' => 'entity/taxrate', 'payload' => ['rate' => 20.0, 'comment' => 'НДС 20']],
        ['method' => 'GET', 'uri' => 'entity/taxrate/taxrate-1', 'payload' => []],
        ['method' => 'PUT', 'uri' => 'entity/taxrate/taxrate-1', 'payload' => ['archived' => true]],
        ['method' => 'DELETE', 'uri' => 'entity/taxrate/taxrate-1', 'payload' => []],
    ]);
});

it('supports tax rate batch routes', function () {
    $this->client->willRespond('POST', 'entity/taxrate/batch', [
        ['id' => 'taxrate-1', 'rate' => 10.0],
    ]);
    $this->client->willRespond('POST', 'entity/taxrate/delete', [
        ['meta' => ['href' => 'https://example.test/taxrate-1', 'type' => 'taxrate']],
    ]);

    $created = $this->api->createTaxRatesBatch(new MoySkladDtoCollection([
        new TaxRateDto(rate: 10.0, comment: 'НДС 10'),
    ]));
    $deleted = $this->api->deleteTaxRatesBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/taxrate-1', type: 'taxrate')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(TaxRateDto::class);
    expect($created->all()[0]->rate)->toBe(10.0);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('exposes tax rates api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->taxRatesApi())->toBeInstanceOf(TaxRatesApi::class);
    expect($sdk->taxRatesApi())->toBeInstanceOf(TaxRatesApiInterface::class);
});
