<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\CashIns\CashInsApi;
use PkmStudio\MoySkladClient\Api\Documents\CashIns\DTOs\CashInDto;
use PkmStudio\MoySkladClient\Api\Documents\CashIns\Filters\CashInFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\CashIns\DTOs\CashInListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new CashInsApi($this->client);
});

it('gets cashins using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/cashin', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getCashInList(filter: CashInFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(CashInListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(CashInDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/cashin',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the CashIn dto shape without losing unknown fields', function () {
    $document = CashInDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports cashins crud routes', function () {
    $this->client->willRespond('POST', 'entity/cashin', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/cashin/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/cashin/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createCashIn(new CashInDto(name: '00001'));
    $received = $this->api->getCashInById('doc-1');
    $updated = $this->api->updateCashIn('doc-1', new CashInDto(applicable: false));
    $this->api->deleteCashIn('doc-1');

    expect($created)->toBeInstanceOf(CashInDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/cashin/doc-1',
        'payload' => [],
    ]);
});

it('exposes cashins api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->cashInsApi())->toBeInstanceOf(CashInsApi::class);
});
