<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\DTOs\Generated\ProductDto;
use PkmStudio\MoySkladClient\DTOs\Generated\ProductListDto;
use PkmStudio\MoySkladClient\Filters\Generated\ProductFilter;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->sdk = new MoySkladClientSdk($this->client);
});

it('accepts generated product filters from the documentation catalog', function () {
    $this->client->willRespond('GET', 'entity/product', [
        'rows' => [['id' => 'p-1', 'article' => 'ABC']],
    ]);

    $this->sdk->productsEndpoint()->getProducts(
        filter: ProductFilter::make()->article('ABC')->archived(false),
    );

    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/product',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'article=ABC;archived=false'],
    ]);
});

it('gets products through the generated Laravel-friendly endpoint', function () {
    $this->client->willRespond('GET', 'entity/product', [
        'rows' => [['id' => 'p-1', 'article' => 'ABC']],
    ]);

    $result = $this->sdk->productsEndpoint()->getProducts(
        limit: 50,
        filter: MoySkladFilter::make()->eq('article', 'ABC'),
    );

    expect($result)->toBeInstanceOf(ProductListDto::class);
    expect($result->get('rows')[0]['article'])->toBe('ABC');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/product',
        'payload' => ['limit' => 50, 'offset' => 0, 'filter' => 'article=ABC'],
    ]);
});

it('creates a product through the generated Laravel-friendly endpoint', function () {
    $this->client->willRespond('POST', 'entity/product', [
        'id' => 'p-1',
        'name' => 'Brake pad',
        'article' => 'ABC',
    ]);

    $result = $this->sdk->productsEndpoint()->createProduct(ProductDto::fromArray([
        'name' => 'Brake pad',
        'article' => 'ABC',
    ]));

    expect($result)->toBeInstanceOf(ProductDto::class);
    expect($result->article)->toBe('ABC');
    expect($this->client->calls[0])->toBe([
        'method' => 'POST',
        'uri' => 'entity/product',
        'payload' => ['name' => 'Brake pad', 'article' => 'ABC'],
    ]);
});
