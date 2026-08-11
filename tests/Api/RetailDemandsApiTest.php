<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\RetailDemandsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\DTOs\RetailDemandDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\Filters\RetailDemandFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\DTOs\RetailDemandListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new RetailDemandsApi($this->client);
});

it('gets retaildemands using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/retaildemand', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getRetailDemandList(filter: RetailDemandFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(RetailDemandListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(RetailDemandDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/retaildemand',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the RetailDemand dto shape without losing unknown fields', function () {
    $document = RetailDemandDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports retaildemands crud routes', function () {
    $this->client->willRespond('POST', 'entity/retaildemand', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/retaildemand/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/retaildemand/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createRetailDemand(new RetailDemandDto(name: '00001'));
    $received = $this->api->getRetailDemandById('doc-1');
    $updated = $this->api->updateRetailDemand('doc-1', new RetailDemandDto(applicable: false));
    $this->api->deleteRetailDemand('doc-1');

    expect($created)->toBeInstanceOf(RetailDemandDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/retaildemand/doc-1',
        'payload' => [],
    ]);
});

it('exposes retaildemands api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->retailDemandsApi())->toBeInstanceOf(RetailDemandsApi::class);
});
