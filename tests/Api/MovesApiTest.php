<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\Moves\MovesApi;
use PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs\MoveDto;
use PkmStudio\MoySkladClient\Api\Documents\Moves\Filters\MoveFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs\MoveListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new MovesApi($this->client);
});

it('gets moves using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/move', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getMoveList(filter: MoveFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(MoveListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(MoveDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/move',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the Move dto shape without losing unknown fields', function () {
    $document = MoveDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports moves crud routes', function () {
    $this->client->willRespond('POST', 'entity/move', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/move/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/move/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createMove(new MoveDto(name: '00001'));
    $received = $this->api->getMoveById('doc-1');
    $updated = $this->api->updateMove('doc-1', new MoveDto(applicable: false));
    $this->api->deleteMove('doc-1');

    expect($created)->toBeInstanceOf(MoveDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/move/doc-1',
        'payload' => [],
    ]);
});

it('exposes moves api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->movesApi())->toBeInstanceOf(MovesApi::class);
});
