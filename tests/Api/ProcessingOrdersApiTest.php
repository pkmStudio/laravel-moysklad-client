<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\ProcessingOrdersApi;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\Filters\ProcessingOrderFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ProcessingOrdersApi($this->client);
});

it('gets processingorders using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/processingorder', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getProcessingOrderList(filter: ProcessingOrderFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(ProcessingOrderListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ProcessingOrderDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/processingorder',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the ProcessingOrder dto shape without losing unknown fields', function () {
    $document = ProcessingOrderDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports processingorders crud routes', function () {
    $this->client->willRespond('POST', 'entity/processingorder', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/processingorder/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/processingorder/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createProcessingOrder(new ProcessingOrderDto(name: '00001'));
    $received = $this->api->getProcessingOrderById('doc-1');
    $updated = $this->api->updateProcessingOrder('doc-1', new ProcessingOrderDto(applicable: false));
    $this->api->deleteProcessingOrder('doc-1');

    expect($created)->toBeInstanceOf(ProcessingOrderDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/processingorder/doc-1',
        'payload' => [],
    ]);
});

it('exposes processingorders api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->processingOrdersApi())->toBeInstanceOf(ProcessingOrdersApi::class);
});
