<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\RetailSalesReturnsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\DTOs\RetailSalesReturnDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\Filters\RetailSalesReturnFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\DTOs\RetailSalesReturnListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new RetailSalesReturnsApi($this->client);
});

it('gets retailsalesreturns using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/retailsalesreturn', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getRetailSalesReturns(filter: RetailSalesReturnFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(RetailSalesReturnListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(RetailSalesReturnDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/retailsalesreturn',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the RetailSalesReturn dto shape without losing unknown fields', function () {
    $document = RetailSalesReturnDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports retailsalesreturns crud routes', function () {
    $this->client->willRespond('POST', 'entity/retailsalesreturn', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/retailsalesreturn/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/retailsalesreturn/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createRetailSalesReturn(new RetailSalesReturnDto(name: '00001'));
    $received = $this->api->getRetailSalesReturnById('doc-1');
    $updated = $this->api->updateRetailSalesReturn('doc-1', new RetailSalesReturnDto(applicable: false));
    $this->api->deleteRetailSalesReturn('doc-1');

    expect($created)->toBeInstanceOf(RetailSalesReturnDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/retailsalesreturn/doc-1',
        'payload' => [],
    ]);
});

it('exposes retailsalesreturns api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->retailSalesReturnsApi())->toBeInstanceOf(RetailSalesReturnsApi::class);
});
