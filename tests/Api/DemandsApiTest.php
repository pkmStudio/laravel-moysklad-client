<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\Demands\DemandsApi;
use PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs\DemandDto;
use PkmStudio\MoySkladClient\Api\Documents\Demands\Filters\DemandFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs\DemandListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new DemandsApi($this->client);
});

it('gets demands using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/demand', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getDemandList(filter: DemandFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(DemandListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(DemandDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/demand',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the Demand dto shape without losing unknown fields', function () {
    $document = DemandDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports demands crud routes', function () {
    $this->client->willRespond('POST', 'entity/demand', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/demand/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/demand/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createDemand(new DemandDto(name: '00001'));
    $received = $this->api->getDemandById('doc-1');
    $updated = $this->api->updateDemand('doc-1', new DemandDto(applicable: false));
    $this->api->deleteDemand('doc-1');

    expect($created)->toBeInstanceOf(DemandDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/demand/doc-1',
        'payload' => [],
    ]);
});

it('exposes demands api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->demandsApi())->toBeInstanceOf(DemandsApi::class);
});
