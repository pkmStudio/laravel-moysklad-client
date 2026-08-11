<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\Losses\LossesApi;
use PkmStudio\MoySkladClient\Api\Documents\Losses\DTOs\LossDto;
use PkmStudio\MoySkladClient\Api\Documents\Losses\Filters\LossFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\Losses\DTOs\LossListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new LossesApi($this->client);
});

it('gets losses using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/loss', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getLossList(filter: LossFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(LossListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(LossDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/loss',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the Loss dto shape without losing unknown fields', function () {
    $document = LossDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports losses crud routes', function () {
    $this->client->willRespond('POST', 'entity/loss', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/loss/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/loss/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createLoss(new LossDto(name: '00001'));
    $received = $this->api->getLossById('doc-1');
    $updated = $this->api->updateLoss('doc-1', new LossDto(applicable: false));
    $this->api->deleteLoss('doc-1');

    expect($created)->toBeInstanceOf(LossDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/loss/doc-1',
        'payload' => [],
    ]);
});

it('exposes losses api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->lossesApi())->toBeInstanceOf(LossesApi::class);
});
