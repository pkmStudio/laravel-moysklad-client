<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\CustomerOrdersApi;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\Filters\CustomerOrderFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new CustomerOrdersApi($this->client);
});

it('gets customerorders using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/customerorder', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getCustomerOrderList(filter: CustomerOrderFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(CustomerOrderListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(CustomerOrderDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/customerorder',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the CustomerOrder dto shape without losing unknown fields', function () {
    $document = CustomerOrderDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports customerorders crud routes', function () {
    $this->client->willRespond('POST', 'entity/customerorder', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/customerorder/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/customerorder/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createCustomerOrder(new CustomerOrderDto(name: '00001'));
    $received = $this->api->getCustomerOrderById('doc-1');
    $updated = $this->api->updateCustomerOrder('doc-1', new CustomerOrderDto(applicable: false));
    $this->api->deleteCustomerOrder('doc-1');

    expect($created)->toBeInstanceOf(CustomerOrderDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/customerorder/doc-1',
        'payload' => [],
    ]);
});

it('exposes customerorders api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->customerOrdersApi())->toBeInstanceOf(CustomerOrdersApi::class);
});
