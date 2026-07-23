<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use PkmStudio\MoySkladClient\Legacy\Endpoints\ProductEndpoint;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    Cache::flush();
    $this->client = new FakeMoySkladClient;
    $this->endpoint = new ProductEndpoint($this->client);
});

it('finds product by article and caches the result', function () {
    $this->client->willRespond('GET', 'entity/product', [
        'rows' => [['id' => 'p-1', 'article' => 'ABC']],
    ]);

    $first = $this->endpoint->findByArticle('ABC');
    $second = $this->endpoint->findByArticle('ABC');

    expect($first)->toBe(['id' => 'p-1', 'article' => 'ABC']);
    expect($second)->toBe($first);
    expect($this->client->calls)->toHaveCount(1); // second call served from cache
});

it('returns null when no product matches the article', function () {
    $this->client->willRespond('GET', 'entity/product', ['rows' => []]);

    expect($this->endpoint->findByArticle('MISSING'))->toBeNull();
});

it('creates a product and clears cache for its known keys', function () {
    Cache::put('moysklad-client:product:article:ABC', ['stale' => true], 3600);

    $this->client->willRespond('POST', 'entity/product', [
        'id' => 'p-1',
        'article' => 'ABC',
        'externalCode' => 'ext-1',
    ]);

    $created = $this->endpoint->create(['name' => 'Test']);

    expect($created['id'])->toBe('p-1');
    expect(Cache::has('moysklad-client:product:article:ABC'))->toBeFalse();
});

it('archives a product by updating the archived flag', function () {
    $this->client->willRespond('PUT', 'entity/product/p-1', ['id' => 'p-1', 'archived' => true]);

    $this->endpoint->archiveById('p-1');

    expect($this->client->calls[0])->toBe([
        'method' => 'PUT',
        'uri' => 'entity/product/p-1',
        'payload' => ['archived' => true],
    ]);
});

it('deletes a product by id', function () {
    $this->endpoint->deleteById('p-1');

    expect($this->client->calls[0])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/product/p-1',
        'payload' => [],
    ]);
});

it('builds a product meta block', function () {
    config(['moysklad-client.base_url' => 'https://api.moysklad.test/api/remap/1.2']);

    $meta = $this->endpoint->productMeta('p-1');

    expect($meta['meta']['href'])->toBe('https://api.moysklad.test/api/remap/1.2/entity/product/p-1');
    expect($meta['meta']['type'])->toBe('product');
});
