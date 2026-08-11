<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\Enters\EntersApi;
use PkmStudio\MoySkladClient\Api\Documents\Enters\DTOs\EnterDto;
use PkmStudio\MoySkladClient\Api\Documents\Enters\Filters\EnterFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\Enters\DTOs\EnterListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new EntersApi($this->client);
});

it('gets enters using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/enter', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getEnterList(filter: EnterFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(EnterListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(EnterDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/enter',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the Enter dto shape without losing unknown fields', function () {
    $document = EnterDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports enters crud routes', function () {
    $this->client->willRespond('POST', 'entity/enter', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/enter/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/enter/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createEnter(new EnterDto(name: '00001'));
    $received = $this->api->getEnterById('doc-1');
    $updated = $this->api->updateEnter('doc-1', new EnterDto(applicable: false));
    $this->api->deleteEnter('doc-1');

    expect($created)->toBeInstanceOf(EnterDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/enter/doc-1',
        'payload' => [],
    ]);
});

it('exposes enters api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->entersApi())->toBeInstanceOf(EntersApi::class);
});
