<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\PurchaseReturnsApi;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\DTOs\PurchaseReturnDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\Filters\PurchaseReturnFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\DTOs\PurchaseReturnListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new PurchaseReturnsApi($this->client);
});

it('gets purchasereturns using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/purchasereturn', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getPurchaseReturnList(filter: PurchaseReturnFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(PurchaseReturnListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(PurchaseReturnDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/purchasereturn',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the PurchaseReturn dto shape without losing unknown fields', function () {
    $document = PurchaseReturnDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports purchasereturns crud routes', function () {
    $this->client->willRespond('POST', 'entity/purchasereturn', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/purchasereturn/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/purchasereturn/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createPurchaseReturn(new PurchaseReturnDto(name: '00001'));
    $received = $this->api->getPurchaseReturnById('doc-1');
    $updated = $this->api->updatePurchaseReturn('doc-1', new PurchaseReturnDto(applicable: false));
    $this->api->deletePurchaseReturn('doc-1');

    expect($created)->toBeInstanceOf(PurchaseReturnDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/purchasereturn/doc-1',
        'payload' => [],
    ]);
});

it('exposes purchasereturns api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->purchaseReturnsApi())->toBeInstanceOf(PurchaseReturnsApi::class);
});
