<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\ProductsApi;
use PkmStudio\MoySkladClient\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\DTOs\ProductDto;
use PkmStudio\MoySkladClient\DTOs\ProductListDto;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ProductsApi($this->client);
});

it('gets products using the SDK method name and returns ProductListDto', function () {
    $this->client->willRespond('GET', 'entity/product', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'p-1', 'name' => 'Brake pad', 'article' => 'ABC']],
    ]);

    $result = $this->api->getProducts(limit: 1000, offset: 0, filter: 'article=ABC');

    expect($result)->toBeInstanceOf(ProductListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ProductDto::class);
    expect($result->rows->all()[0]->article)->toBe('ABC');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/product',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'article=ABC'],
    ]);
});

it('gets a product by id', function () {
    $this->client->willRespond('GET', 'entity/product/p-1', [
        'id' => 'p-1',
        'name' => 'Brake pad',
    ]);

    $product = $this->api->getProductById('p-1', expand: 'productFolder');

    expect($product)->toBeInstanceOf(ProductDto::class);
    expect($product->id)->toBe('p-1');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/product/p-1',
        'payload' => ['expand' => 'productFolder'],
    ]);
});

it('creates a product from a Product DTO', function () {
    $this->client->willRespond('POST', 'entity/product', [
        'id' => 'p-1',
        'name' => 'Brake pad',
        'article' => 'ABC',
    ]);

    $created = $this->api->createProduct(new ProductDto(name: 'Brake pad', article: 'ABC'));

    expect($created)->toBeInstanceOf(ProductDto::class);
    expect($created->id)->toBe('p-1');
    expect($this->client->calls[0])->toBe([
        'method' => 'POST',
        'uri' => 'entity/product',
        'payload' => ['name' => 'Brake pad', 'article' => 'ABC'],
    ]);
});

it('updates and deletes a product using SDK method names', function () {
    $this->client->willRespond('PUT', 'entity/product/p-1', [
        'id' => 'p-1',
        'archived' => true,
    ]);

    $updated = $this->api->updateProduct('p-1', new ProductDto(archived: true));
    $this->api->deleteProduct('p-1');

    expect($updated->archived)->toBeTrue();
    expect($this->client->calls[0])->toBe([
        'method' => 'PUT',
        'uri' => 'entity/product/p-1',
        'payload' => ['archived' => true],
    ]);
    expect($this->client->calls[1])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/product/p-1',
        'payload' => [],
    ]);
});

it('creates products in batch from a DTO collection', function () {
    $this->client->willRespond('POST', 'entity/product/batch', [
        ['id' => 'p-1', 'name' => 'One'],
        ['id' => 'p-2', 'name' => 'Two'],
    ]);

    $created = $this->api->createProductsBatch(new MoySkladDtoCollection([
        new ProductDto(name: 'One'),
        new ProductDto(name: 'Two'),
    ]));

    expect($created)->toHaveCount(2);
    expect($created->all()[1])->toBeInstanceOf(ProductDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'POST',
        'uri' => 'entity/product/batch',
        'payload' => [
            ['name' => 'One'],
            ['name' => 'Two'],
        ],
    ]);
});

it('gets product metadata', function () {
    $this->client->willRespond('GET', 'entity/product/metadata', [
        'meta' => ['href' => 'https://api.moysklad.test/api/remap/1.2/entity/product/metadata'],
        'attributes' => [['id' => 'a-1', 'name' => 'Color']],
    ]);

    $metadata = $this->api->getMetadata();

    expect($metadata)->toBeInstanceOf(MetadataDto::class);
    expect($metadata->attributes[0]['name'])->toBe('Color');
});
