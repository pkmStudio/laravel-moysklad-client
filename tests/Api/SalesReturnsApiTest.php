<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\SalesReturnsApi;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\DTOs\SalesReturnDto;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\Filters\SalesReturnFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\DTOs\SalesReturnListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new SalesReturnsApi($this->client);
});

it('gets salesreturns using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/salesreturn', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getSalesReturnList(filter: SalesReturnFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(SalesReturnListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(SalesReturnDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/salesreturn',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the SalesReturn dto shape without losing unknown fields', function () {
    $document = SalesReturnDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports salesreturns crud routes', function () {
    $this->client->willRespond('POST', 'entity/salesreturn', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/salesreturn/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/salesreturn/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createSalesReturn(new SalesReturnDto(name: '00001'));
    $received = $this->api->getSalesReturnById('doc-1');
    $updated = $this->api->updateSalesReturn('doc-1', new SalesReturnDto(applicable: false));
    $this->api->deleteSalesReturn('doc-1');

    expect($created)->toBeInstanceOf(SalesReturnDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/salesreturn/doc-1',
        'payload' => [],
    ]);
});

it('exposes salesreturns api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->salesReturnsApi())->toBeInstanceOf(SalesReturnsApi::class);
});
