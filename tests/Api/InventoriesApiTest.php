<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\Inventories\InventoriesApi;
use PkmStudio\MoySkladClient\Api\Documents\Inventories\DTOs\InventoryDto;
use PkmStudio\MoySkladClient\Api\Documents\Inventories\Filters\InventoryFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\Inventories\DTOs\InventoryListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new InventoriesApi($this->client);
});

it('gets inventories using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/inventory', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getInventoryList(filter: InventoryFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(InventoryListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(InventoryDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/inventory',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the Inventory dto shape without losing unknown fields', function () {
    $document = InventoryDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports inventories crud routes', function () {
    $this->client->willRespond('POST', 'entity/inventory', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/inventory/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/inventory/doc-1', ['id' => 'doc-1', 'name' => '00002']);

    $created = $this->api->createInventory(new InventoryDto(name: '00001'));
    $received = $this->api->getInventoryById('doc-1');
    $updated = $this->api->updateInventory('doc-1', new InventoryDto(name: '00002'));
    $this->api->deleteInventory('doc-1');

    expect($created)->toBeInstanceOf(InventoryDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->name)->toBe('00002');
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/inventory/doc-1',
        'payload' => [],
    ]);
});

it('exposes inventories api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->inventoriesApi())->toBeInstanceOf(InventoriesApi::class);
});
