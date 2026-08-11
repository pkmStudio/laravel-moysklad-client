<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\FactureIns\FactureInsApi;
use PkmStudio\MoySkladClient\Api\Documents\FactureIns\DTOs\FactureInDto;
use PkmStudio\MoySkladClient\Api\Documents\FactureIns\Filters\FactureInFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\FactureIns\DTOs\FactureInListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new FactureInsApi($this->client);
});

it('gets factureins using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/facturein', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getFactureIns(filter: FactureInFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(FactureInListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(FactureInDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/facturein',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the FactureIn dto shape without losing unknown fields', function () {
    $document = FactureInDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports factureins crud routes', function () {
    $this->client->willRespond('POST', 'entity/facturein', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/facturein/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/facturein/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createFactureIn(new FactureInDto(name: '00001'));
    $received = $this->api->getFactureInById('doc-1');
    $updated = $this->api->updateFactureIn('doc-1', new FactureInDto(applicable: false));
    $this->api->deleteFactureIn('doc-1');

    expect($created)->toBeInstanceOf(FactureInDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/facturein/doc-1',
        'payload' => [],
    ]);
});

it('exposes factureins api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->factureInsApi())->toBeInstanceOf(FactureInsApi::class);
});
