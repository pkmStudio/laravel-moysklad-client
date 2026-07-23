<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use PkmStudio\MoySkladClient\Legacy\Endpoints\CounterpartyEndpoint;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    Cache::flush();
    $this->client = new FakeMoySkladClient;
    $this->endpoint = new CounterpartyEndpoint($this->client);
});

it('finds a counterparty by name and caches the result', function () {
    $this->client->willRespond('GET', 'entity/counterparty', ['rows' => [['id' => 'c-1', 'name' => 'Ozon']]]);

    $first = $this->endpoint->findByName('Ozon');
    $second = $this->endpoint->findByName('Ozon');

    expect($first)->toBe(['id' => 'c-1', 'name' => 'Ozon']);
    expect($second)->toBe($first);
    expect($this->client->calls)->toHaveCount(1);
});

it('returns null when no counterparty matches', function () {
    $this->client->willRespond('GET', 'entity/counterparty', ['rows' => []]);

    expect($this->endpoint->findByName('Unknown'))->toBeNull();
});
