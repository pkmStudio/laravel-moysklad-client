<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders\ProductFoldersApi;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders\DTOs\ProductFolderDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders\DTOs\ProductFolderListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders\Filters\ProductFolderFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ProductFoldersApi($this->client);
});

it('gets product folders using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/productfolder', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'f-1', 'name' => 'Колодки']],
    ]);

    $result = $this->api->getProductFolders(
        filter: ProductFolderFilter::make()->name('Колодки')->archived(false),
    );

    expect($result)->toBeInstanceOf(ProductFolderListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ProductFolderDto::class);
    expect($result->rows->all()[0]->name)->toBe('Колодки');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/productfolder',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=Колодки;archived=false'],
    ]);
});

it('hydrates the product folder dto shape without losing unknown fields', function () {
    $folder = ProductFolderDto::fromArray([
        'id' => 'f-1',
        'name' => 'Колодки',
        'pathName' => 'Запчасти',
        'vat' => 20,
        'vatEnabled' => true,
        'productFolder' => ['meta' => ['href' => 'https://example.test/parent']],
        'unknownField' => 'kept',
    ]);

    expect($folder->pathName)->toBe('Запчасти');
    expect($folder->vat)->toBe(20);
    expect($folder->vatEnabled)->toBeTrue();
    expect($folder->productFolder['meta']['href'])->toBe('https://example.test/parent');
    expect($folder->toArray()['unknownField'])->toBe('kept');
});

it('gets a product folder by id', function () {
    $this->client->willRespond('GET', 'entity/productfolder/f-1', [
        'id' => 'f-1',
        'name' => 'Колодки',
    ]);

    $folder = $this->api->getProductFolderById('f-1', expand: 'productFolder');

    expect($folder)->toBeInstanceOf(ProductFolderDto::class);
    expect($folder->id)->toBe('f-1');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/productfolder/f-1',
        'payload' => ['expand' => 'productFolder'],
    ]);
});

it('creates a product folder from dto', function () {
    $this->client->willRespond('POST', 'entity/productfolder', [
        'id' => 'f-1',
        'name' => 'Колодки',
    ]);

    $created = $this->api->createProductFolder(new ProductFolderDto(
        name: 'Колодки',
        productFolder: ['meta' => ['href' => 'https://example.test/parent']],
    ));

    expect($created)->toBeInstanceOf(ProductFolderDto::class);
    expect($created->id)->toBe('f-1');
    expect($this->client->calls[0])->toBe([
        'method' => 'POST',
        'uri' => 'entity/productfolder',
        'payload' => [
            'name' => 'Колодки',
            'productFolder' => ['meta' => ['href' => 'https://example.test/parent']],
        ],
    ]);
});

it('updates and deletes a product folder', function () {
    $this->client->willRespond('PUT', 'entity/productfolder/f-1', [
        'id' => 'f-1',
        'archived' => true,
    ]);

    $updated = $this->api->updateProductFolder('f-1', new ProductFolderDto(archived: true));
    $this->api->deleteProductFolder('f-1');

    expect($updated->archived)->toBeTrue();
    expect($this->client->calls[0])->toBe([
        'method' => 'PUT',
        'uri' => 'entity/productfolder/f-1',
        'payload' => ['archived' => true],
    ]);
    expect($this->client->calls[1])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/productfolder/f-1',
        'payload' => [],
    ]);
});

it('creates product folders in batch', function () {
    $this->client->willRespond('POST', 'entity/productfolder/batch', [
        ['id' => 'f-1', 'name' => 'One'],
        ['id' => 'f-2', 'name' => 'Two'],
    ]);

    $created = $this->api->createProductFoldersBatch(new MoySkladDtoCollection([
        new ProductFolderDto(name: 'One'),
        new ProductFolderDto(name: 'Two'),
    ]));

    expect($created)->toHaveCount(2);
    expect($created->all()[0])->toBeInstanceOf(ProductFolderDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'POST',
        'uri' => 'entity/productfolder/batch',
        'payload' => [
            ['name' => 'One'],
            ['name' => 'Two'],
        ],
    ]);
});

it('deletes product folders in batch', function () {
    $this->client->willRespond('POST', 'entity/productfolder/delete', [
        ['meta' => ['href' => 'https://example.test/f-1', 'type' => 'productfolder']],
    ]);

    $deleted = $this->api->deleteProductFoldersBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/f-1', type: 'productfolder')),
    ]));

    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'POST',
        'uri' => 'entity/productfolder/delete',
        'payload' => [
            ['meta' => ['href' => 'https://example.test/f-1', 'type' => 'productfolder']],
        ],
    ]);
});

it('exposes product folders api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->productFoldersApi())->toBeInstanceOf(ProductFoldersApi::class);
});
