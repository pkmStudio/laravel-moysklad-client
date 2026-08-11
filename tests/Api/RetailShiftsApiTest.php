<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\RetailShifts\RetailShiftsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailShifts\DTOs\RetailShiftDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailShifts\Filters\RetailShiftFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\RetailShifts\DTOs\RetailShiftListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new RetailShiftsApi($this->client);
});

it('gets retailshifts using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/retailshift', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getRetailShifts(filter: RetailShiftFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(RetailShiftListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(RetailShiftDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/retailshift',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the RetailShift dto shape without losing unknown fields', function () {
    $document = RetailShiftDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports retailshifts crud routes', function () {
    $this->client->willRespond('POST', 'entity/retailshift', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/retailshift/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/retailshift/doc-1', ['id' => 'doc-1', 'name' => '00002']);

    $created = $this->api->createRetailShift(new RetailShiftDto(name: '00001'));
    $received = $this->api->getRetailShiftById('doc-1');
    $updated = $this->api->updateRetailShift('doc-1', new RetailShiftDto(name: '00002'));
    $this->api->deleteRetailShift('doc-1');

    expect($created)->toBeInstanceOf(RetailShiftDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->name)->toBe('00002');
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/retailshift/doc-1',
        'payload' => [],
    ]);
});

it('exposes retailshifts api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->retailShiftsApi())->toBeInstanceOf(RetailShiftsApi::class);
});
