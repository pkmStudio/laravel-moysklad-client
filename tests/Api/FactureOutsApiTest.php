<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\FactureOuts\FactureOutsApi;
use PkmStudio\MoySkladClient\Api\Documents\FactureOuts\DTOs\FactureOutDto;
use PkmStudio\MoySkladClient\Api\Documents\FactureOuts\Filters\FactureOutFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\FactureOuts\DTOs\FactureOutListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new FactureOutsApi($this->client);
});

it('gets factureouts using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/factureout', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getFactureOuts(filter: FactureOutFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(FactureOutListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(FactureOutDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/factureout',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the FactureOut dto shape without losing unknown fields', function () {
    $document = FactureOutDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports factureouts crud routes', function () {
    $this->client->willRespond('POST', 'entity/factureout', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/factureout/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/factureout/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createFactureOut(new FactureOutDto(name: '00001'));
    $received = $this->api->getFactureOutById('doc-1');
    $updated = $this->api->updateFactureOut('doc-1', new FactureOutDto(applicable: false));
    $this->api->deleteFactureOut('doc-1');

    expect($created)->toBeInstanceOf(FactureOutDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/factureout/doc-1',
        'payload' => [],
    ]);
});

it('exposes factureouts api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->factureOutsApi())->toBeInstanceOf(FactureOutsApi::class);
});
