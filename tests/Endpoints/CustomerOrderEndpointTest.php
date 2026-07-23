<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use PkmStudio\MoySkladClient\Legacy\Endpoints\CustomerOrderEndpoint;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    Cache::flush();
    $this->client = new FakeMoySkladClient;
    $this->endpoint = new CustomerOrderEndpoint($this->client);
});

it('iterates orders across pages until exhausted', function () {
    $this->client->willRespond('GET', 'entity/customerorder', [
        'rows' => [['id' => 'o-1']],
        'meta' => ['size' => 1],
    ]);

    $orders = iterator_to_array($this->endpoint->iterateByPeriod(
        \Carbon\Carbon::parse('2026-01-01'),
        \Carbon\Carbon::parse('2026-01-31'),
    ));

    expect($orders)->toBe([['id' => 'o-1']]);
});

it('finds an order by external code', function () {
    $this->client->willRespond('GET', 'entity/customerorder', ['rows' => [['id' => 'o-1', 'externalCode' => 'EXT-1']]]);

    expect($this->endpoint->findByExternalCode('EXT-1'))->toBe(['id' => 'o-1', 'externalCode' => 'EXT-1']);
});

it('creates a customer order', function () {
    $this->client->willRespond('POST', 'entity/customerorder', ['id' => 'o-1']);

    $created = $this->endpoint->create(['name' => 'Order 1']);

    expect($created)->toBe(['id' => 'o-1']);
});

it('finds a state by its account-specific name and caches the result', function () {
    $this->client->willRespond('GET', 'entity/customerorder/metadata', [
        'states' => [
            ['id' => 's-1', 'name' => 'New'],
            ['id' => 's-2', 'name' => 'Shipped'],
        ],
    ]);

    $first = $this->endpoint->findStateByName('Shipped');
    $second = $this->endpoint->findStateByName('Shipped');

    expect($first)->toBe(['id' => 's-2', 'name' => 'Shipped']);
    expect($second)->toBe($first);
    expect($this->client->calls)->toHaveCount(1);
});

it('returns null when no state matches the given name', function () {
    $this->client->willRespond('GET', 'entity/customerorder/metadata', ['states' => []]);

    expect($this->endpoint->findStateByName('Unknown'))->toBeNull();
});

it('updates order state via a state meta block', function () {
    config(['moysklad-client.base_url' => 'https://api.moysklad.test/api/remap/1.2']);

    $this->client->willRespond('PUT', 'entity/customerorder/o-1?expand=state', ['id' => 'o-1']);

    $this->endpoint->updateState('o-1', 's-2');

    $payload = $this->client->calls[0]['payload'];
    expect($payload['state']['meta']['href'])
        ->toBe('https://api.moysklad.test/api/remap/1.2/entity/customerorder/metadata/states/s-2');
});
