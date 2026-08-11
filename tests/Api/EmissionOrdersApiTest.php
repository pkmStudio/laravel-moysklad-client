<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\EmissionOrdersApi;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs\EmissionOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\Filters\EmissionOrderFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs\EmissionOrderListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new EmissionOrdersApi($this->client);
});

it('gets emissionorders using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/emissionorder', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getEmissionOrderList(filter: EmissionOrderFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(EmissionOrderListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(EmissionOrderDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/emissionorder',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the EmissionOrder dto shape without losing unknown fields', function () {
    $document = EmissionOrderDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('exposes emissionorders api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->emissionOrdersApi())->toBeInstanceOf(EmissionOrdersApi::class);
});
