<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\Supplies\SuppliesApi;
use PkmStudio\MoySkladClient\Api\Documents\Supplies\DTOs\SupplyDto;
use PkmStudio\MoySkladClient\Api\Documents\Supplies\Filters\SupplyFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\Supplies\DTOs\SupplyListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new SuppliesApi($this->client);
});

it('gets supplies using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/supply', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getSupplyList(filter: SupplyFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(SupplyListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(SupplyDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/supply',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the Supply dto shape without losing unknown fields', function () {
    $document = SupplyDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports supplies crud routes', function () {
    $this->client->willRespond('POST', 'entity/supply', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/supply/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/supply/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createSupply(new SupplyDto(name: '00001'));
    $received = $this->api->getSupplyById('doc-1');
    $updated = $this->api->updateSupply('doc-1', new SupplyDto(applicable: false));
    $this->api->deleteSupply('doc-1');

    expect($created)->toBeInstanceOf(SupplyDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/supply/doc-1',
        'payload' => [],
    ]);
});

it('exposes supplies api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->suppliesApi())->toBeInstanceOf(SuppliesApi::class);
});
