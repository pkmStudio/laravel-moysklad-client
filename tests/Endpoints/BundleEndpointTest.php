<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use PkmStudio\MoySkladClient\Legacy\Endpoints\BundleEndpoint;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    Cache::flush();
    $this->client = new FakeMoySkladClient;
    $this->endpoint = new BundleEndpoint($this->client);
});

it('returns null for an empty id', function () {
    expect($this->endpoint->findById(''))->toBeNull();
});

it('finds a bundle by id and caches the result', function () {
    $this->client->willRespond('GET', 'entity/bundle/b-1', ['id' => 'b-1']);

    $first = $this->endpoint->findById('b-1');
    $second = $this->endpoint->findById('b-1');

    expect($first)->toBe(['id' => 'b-1']);
    expect($this->client->calls)->toHaveCount(1);
    expect($second)->toBe($first);
});

it('finds a bundle by article, trimming whitespace', function () {
    $this->client->willRespond('GET', 'entity/bundle', ['rows' => [['id' => 'b-1', 'article' => 'K-1']]]);

    $result = $this->endpoint->findByArticle('  K-1  ');

    expect($result)->toBe(['id' => 'b-1', 'article' => 'K-1']);
});

it('clears the previous article cache entry on update', function () {
    Cache::put('moysklad-client:bundle:article:OLD', ['stale' => true], 3600);

    $this->client->willRespond('PUT', 'entity/bundle/b-1', ['id' => 'b-1', 'article' => 'NEW']);

    $this->endpoint->updateById('b-1', ['article' => 'NEW'], previousArticle: 'OLD');

    expect(Cache::has('moysklad-client:bundle:article:OLD'))->toBeFalse();
});

it('archives a bundle by updating the archived flag', function () {
    $this->client->willRespond('PUT', 'entity/bundle/b-1', ['id' => 'b-1', 'archived' => true]);

    $this->endpoint->archiveById('b-1');

    expect($this->client->calls[0]['payload'])->toBe(['archived' => true]);
});

it('deletes a bundle by id', function () {
    $this->endpoint->deleteById('b-1');

    expect($this->client->calls[0])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/bundle/b-1',
        'payload' => [],
    ]);
});
