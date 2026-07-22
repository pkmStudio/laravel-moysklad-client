<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\RemapApi;
use PkmStudio\MoySkladClient\Exceptions\MoySkladRouteException;
use PkmStudio\MoySkladClient\Generated\OpenApiRouteCatalog;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new RemapApi($this->client);
});

it('contains generated Remap routes from the OpenAPI specification', function () {
    $operations = OpenApiRouteCatalog::operations();

    expect($operations)->toHaveKey('getProducts')
        ->and($operations)->toHaveKey('createCustomerOrder')
        ->and($operations)->toHaveKey('deleteProductsBatch')
        ->and($operations)->toHaveCount(1141)
        ->and($operations['getProducts']['method'])->toBe('GET')
        ->and($operations['getProducts']['path'])->toBe('entity/product');
});

it('calls a generated operation by operation id', function () {
    $this->client->willRespond('GET', 'entity/product', [
        'rows' => [['id' => 'p-1', 'article' => 'ABC']],
    ]);

    $result = $this->api->operation('getProducts', query: [
        'limit' => 10,
        'filter' => 'article=ABC',
    ]);

    expect($result['rows'][0]['article'])->toBe('ABC');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/product',
        'payload' => ['limit' => 10, 'filter' => 'article=ABC'],
    ]);
});

it('calls a generated operation with path parameters and raw payload', function () {
    $this->client->willRespond('PUT', 'entity/product/p-1', [
        'id' => 'p-1',
        'archived' => true,
    ]);

    $result = $this->api->operation('updateProduct', path: ['id' => 'p-1'], payload: [
        'archived' => true,
    ]);

    expect($result['archived'])->toBeTrue();
    expect($this->client->calls[0])->toBe([
        'method' => 'PUT',
        'uri' => 'entity/product/p-1',
        'payload' => ['archived' => true],
    ]);
});

it('calls a generated route by method and path template', function () {
    $this->client->willRespond('GET', 'entity/product/p-1', ['id' => 'p-1']);

    $result = $this->api->route('GET', 'entity/product/{id}', path: ['id' => 'p-1']);

    expect($result['id'])->toBe('p-1');
});

it('fails when a required path parameter is missing', function () {
    expect(fn () => $this->api->operation('getProductById'))
        ->toThrow(MoySkladRouteException::class, 'path-параметр id');
});
