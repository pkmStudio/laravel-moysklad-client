<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\InternalOrdersApi;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs\InternalOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\Filters\InternalOrderFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs\InternalOrderListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new InternalOrdersApi($this->client);
});

it('gets internalorders using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/internalorder', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getInternalOrderList(filter: InternalOrderFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(InternalOrderListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(InternalOrderDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/internalorder',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the InternalOrder dto shape without losing unknown fields', function () {
    $document = InternalOrderDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports internalorders crud routes', function () {
    $this->client->willRespond('POST', 'entity/internalorder', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/internalorder/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/internalorder/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createInternalOrder(new InternalOrderDto(name: '00001'));
    $received = $this->api->getInternalOrderById('doc-1');
    $updated = $this->api->updateInternalOrder('doc-1', new InternalOrderDto(applicable: false));
    $this->api->deleteInternalOrder('doc-1');

    expect($created)->toBeInstanceOf(InternalOrderDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/internalorder/doc-1',
        'payload' => [],
    ]);
});

it('exposes internalorders api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->internalOrdersApi())->toBeInstanceOf(InternalOrdersApi::class);
});
