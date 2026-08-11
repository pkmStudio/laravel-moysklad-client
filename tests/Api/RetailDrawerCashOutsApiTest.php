<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts\RetailDrawerCashOutsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts\DTOs\RetailDrawerCashOutDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts\Filters\RetailDrawerCashOutFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts\DTOs\RetailDrawerCashOutListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new RetailDrawerCashOutsApi($this->client);
});

it('gets retaildrawercashouts using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/retaildrawercashout', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getRetailDrawerCashOutList(filter: RetailDrawerCashOutFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(RetailDrawerCashOutListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(RetailDrawerCashOutDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/retaildrawercashout',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the RetailDrawerCashOut dto shape without losing unknown fields', function () {
    $document = RetailDrawerCashOutDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports retaildrawercashouts crud routes', function () {
    $this->client->willRespond('POST', 'entity/retaildrawercashout', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/retaildrawercashout/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/retaildrawercashout/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createRetailDrawerCashOut(new RetailDrawerCashOutDto(name: '00001'));
    $received = $this->api->getRetailDrawerCashOutById('doc-1');
    $updated = $this->api->updateRetailDrawerCashOut('doc-1', new RetailDrawerCashOutDto(applicable: false));
    $this->api->deleteRetailDrawerCashOut('doc-1');

    expect($created)->toBeInstanceOf(RetailDrawerCashOutDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/retaildrawercashout/doc-1',
        'payload' => [],
    ]);
});

it('exposes retaildrawercashouts api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->retailDrawerCashOutsApi())->toBeInstanceOf(RetailDrawerCashOutsApi::class);
});
