<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Things\Contracts\ThingsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Things\DTOs\ThingDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Things\DTOs\ThingListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Things\Filters\ThingFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\Things\ThingsApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ThingsApi($this->client);
});

it('gets things using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/thing', [
        'rows' => [['id' => 'thing-1', 'name' => '1-100', 'description' => 'Серия']],
    ]);

    $result = $this->api->getThings(
        search: '1-',
        filter: ThingFilter::make()->nameContains('100')->descriptionContains('Серия'),
        order: 'name,asc',
    );

    expect($result)->toBeInstanceOf(ThingListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ThingDto::class);
    expect($result->rows->all()[0]->name)->toBe('1-100');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/thing',
        'payload' => [
            'limit' => 1000,
            'offset' => 0,
            'search' => '1-',
            'filter' => 'name~100;description~Серия',
            'order' => 'name,asc',
        ],
    ]);
});

it('hydrates the thing dto shape without losing unknown fields', function () {
    $thing = ThingDto::fromArray([
        'meta' => ['href' => 'https://example.test/thing-1', 'type' => 'thing'],
        'id' => 'thing-1',
        'accountId' => 'account-1',
        'name' => '1-100',
        'description' => 'Комментарий',
        'unknownField' => 'kept',
    ]);

    expect($thing->meta)->toBeInstanceOf(MetaDto::class);
    expect($thing->accountId)->toBe('account-1');
    expect($thing->description)->toBe('Комментарий');
    expect($thing->toArray()['unknownField'])->toBe('kept');
});

it('gets a thing by id', function () {
    $this->client->willRespond('GET', 'entity/thing/thing-1', [
        'id' => 'thing-1',
        'name' => '1-100',
    ]);

    $thing = $this->api->getThingById('thing-1');

    expect($thing)->toBeInstanceOf(ThingDto::class);
    expect($thing->name)->toBe('1-100');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/thing/thing-1',
        'payload' => [],
    ]);
});

it('exposes things api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->thingsApi())->toBeInstanceOf(ThingsApi::class);
    expect($sdk->thingsApi())->toBeInstanceOf(ThingsApiInterface::class);
});
