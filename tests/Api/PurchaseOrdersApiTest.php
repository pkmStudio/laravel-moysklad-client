<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\PurchaseOrdersApi;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\DTOs\PurchaseOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\Filters\PurchaseOrderFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\DTOs\PurchaseOrderListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new PurchaseOrdersApi($this->client);
});

it('gets purchaseorders using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/purchaseorder', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getPurchaseOrderList(filter: PurchaseOrderFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(PurchaseOrderListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(PurchaseOrderDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/purchaseorder',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the PurchaseOrder dto shape without losing unknown fields', function () {
    $document = PurchaseOrderDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports purchaseorders crud routes', function () {
    $this->client->willRespond('POST', 'entity/purchaseorder', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/purchaseorder/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/purchaseorder/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createPurchaseOrder(new PurchaseOrderDto(name: '00001'));
    $received = $this->api->getPurchaseOrderById('doc-1');
    $updated = $this->api->updatePurchaseOrder('doc-1', new PurchaseOrderDto(applicable: false));
    $this->api->deletePurchaseOrder('doc-1');

    expect($created)->toBeInstanceOf(PurchaseOrderDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/purchaseorder/doc-1',
        'payload' => [],
    ]);
});

it('exposes purchaseorders api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->purchaseOrdersApi())->toBeInstanceOf(PurchaseOrdersApi::class);
});
