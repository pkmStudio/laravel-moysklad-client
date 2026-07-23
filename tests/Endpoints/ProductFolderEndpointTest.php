<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use PkmStudio\MoySkladClient\Legacy\Endpoints\ProductFolderEndpoint;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    Cache::flush();
    $this->client = new FakeMoySkladClient;
    $this->endpoint = new ProductFolderEndpoint($this->client);
});

it('finds a folder by name', function () {
    $this->client->willRespond('GET', 'entity/productfolder', ['rows' => [['id' => 'f-1', 'name' => 'Колодки']]]);

    expect($this->endpoint->findByName('Колодки'))->toBe(['id' => 'f-1', 'name' => 'Колодки']);
});

it('creates a folder with a parent meta block when parentId is given', function () {
    config(['moysklad-client.base_url' => 'https://api.moysklad.test/api/remap/1.2']);

    $this->client->willRespond('POST', 'entity/productfolder', ['id' => 'f-2', 'name' => 'Sub']);

    $this->endpoint->create('Sub', 'f-1');

    $payload = $this->client->calls[0]['payload'];
    expect($payload['name'])->toBe('Sub');
    expect($payload['productFolder']['meta']['href'])
        ->toBe('https://api.moysklad.test/api/remap/1.2/entity/productfolder/f-1');
});

it('ensures a folder exists by creating it when missing', function () {
    $this->client->willRespond('GET', 'entity/productfolder', ['rows' => []]);
    $this->client->willRespond('POST', 'entity/productfolder', ['id' => 'f-1', 'name' => 'New']);

    $folder = $this->endpoint->ensureByName('New');

    expect($folder)->toBe(['id' => 'f-1', 'name' => 'New']);
});

it('returns null for an empty ensurePath entry', function () {
    expect($this->endpoint->ensurePath(['']))->toBeNull();
});

it('checks whether a product belongs to a folder', function () {
    $product = ['productFolder' => ['meta' => ['href' => 'https://api.moysklad.test/api/remap/1.2/entity/productfolder/f-1']]];

    expect($this->endpoint->containsProduct($product, 'f-1'))->toBeTrue();
    expect($this->endpoint->containsProduct($product, 'f-2'))->toBeFalse();
});
