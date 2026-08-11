<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashIns\RetailDrawerCashInsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashIns\DTOs\RetailDrawerCashInDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashIns\Filters\RetailDrawerCashInFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashIns\DTOs\RetailDrawerCashInListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new RetailDrawerCashInsApi($this->client);
});

it('gets retaildrawercashins using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/retaildrawercashin', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getRetailDrawerCashInList(filter: RetailDrawerCashInFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(RetailDrawerCashInListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(RetailDrawerCashInDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/retaildrawercashin',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the RetailDrawerCashIn dto shape without losing unknown fields', function () {
    $document = RetailDrawerCashInDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports retaildrawercashins crud routes', function () {
    $this->client->willRespond('POST', 'entity/retaildrawercashin', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/retaildrawercashin/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/retaildrawercashin/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createRetailDrawerCashIn(new RetailDrawerCashInDto(name: '00001'));
    $received = $this->api->getRetailDrawerCashInById('doc-1');
    $updated = $this->api->updateRetailDrawerCashIn('doc-1', new RetailDrawerCashInDto(applicable: false));
    $this->api->deleteRetailDrawerCashIn('doc-1');

    expect($created)->toBeInstanceOf(RetailDrawerCashInDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/retaildrawercashin/doc-1',
        'payload' => [],
    ]);
});

it('exposes retaildrawercashins api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->retailDrawerCashInsApi())->toBeInstanceOf(RetailDrawerCashInsApi::class);
});
