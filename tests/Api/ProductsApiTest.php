<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\Products\ProductsApi;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\ImageDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\ImageListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\StoreBalanceDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\StoreBalanceListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\Filters\ProductFilter;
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

it('gets products using a typed ProductFilter', function () {
    $this->client->willRespond('GET', 'entity/product', [
        'rows' => [['id' => 'p-1', 'article' => 'ABC']],
    ]);

    $this->api->getProducts(
        filter: ProductFilter::make()->article('ABC')->archived(false),
    );

    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/product',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'article=ABC;archived=false'],
    ]);
});

it('hydrates the full product dto shape without losing unknown fields', function () {
    $product = ProductDto::fromArray([
        'id' => 'p-1',
        'name' => 'Brake pad',
        'article' => 'ABC',
        'vat' => 20,
        'vatEnabled' => true,
        'salePrices' => [['value' => 1200]],
        'barcodes' => [['ean13' => '1234567890123']],
        'unknownField' => 'kept',
    ]);

    expect($product->vat)->toBe(20);
    expect($product->vatEnabled)->toBeTrue();
    expect($product->salePrices[0]['value'])->toBe(1200);
    expect($product->barcodes[0]['ean13'])->toBe('1234567890123');
    expect($product->toArray()['unknownField'])->toBe('kept');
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

it('supports product images routes', function () {
    $this->client->willRespond('GET', 'entity/product/p-1/images', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['filename' => 'photo.png']],
    ]);
    $this->client->willRespond('POST', 'entity/product/p-1/images', [
        ['filename' => 'photo.png'],
    ]);

    $images = $this->api->getProductImages('p-1');
    $created = $this->api->addProductImage('p-1', new FileUploadDto(
        filename: 'photo.png',
        content: 'base64',
    ));
    $this->api->deleteProductImage('p-1', 'img-1');
    $this->api->deleteProductImages('p-1', new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/img-1', type: 'image')),
    ]));

    expect($images)->toBeInstanceOf(ImageListDto::class);
    expect($images->rows->all()[0])->toBeInstanceOf(ImageDto::class);
    expect($created->all()[0])->toBeInstanceOf(ImageDto::class);
    expect($this->client->calls)->toBe([
        [
            'method' => 'GET',
            'uri' => 'entity/product/p-1/images',
            'payload' => ['limit' => 1000, 'offset' => 0],
        ],
        [
            'method' => 'POST',
            'uri' => 'entity/product/p-1/images',
            'payload' => ['filename' => 'photo.png', 'content' => 'base64'],
        ],
        [
            'method' => 'DELETE',
            'uri' => 'entity/product/p-1/images/img-1',
            'payload' => [],
        ],
        [
            'method' => 'POST',
            'uri' => 'entity/product/p-1/images/delete',
            'payload' => [
                ['meta' => ['href' => 'https://example.test/img-1', 'type' => 'image']],
            ],
        ],
    ]);
});

it('supports product files routes', function () {
    $this->client->willRespond('GET', 'entity/product/p-1/files', [
        'rows' => [['filename' => 'doc.pdf']],
    ]);
    $this->client->willRespond('POST', 'entity/product/p-1/files', [
        ['filename' => 'doc.pdf'],
    ]);

    $files = $this->api->getProductFiles('p-1');
    $created = $this->api->addProductFiles('p-1', new MoySkladDtoCollection([
        new FileUploadDto(filename: 'doc.pdf', content: 'base64'),
    ]));
    $this->api->deleteProductFile('p-1', 'file-1');

    expect($files)->toBeInstanceOf(FileListDto::class);
    expect($files->rows->all()[0])->toBeInstanceOf(FileDto::class);
    expect($created->all()[0])->toBeInstanceOf(FileDto::class);
    expect($this->client->calls)->toBe([
        [
            'method' => 'GET',
            'uri' => 'entity/product/p-1/files',
            'payload' => ['limit' => 1000, 'offset' => 0],
        ],
        [
            'method' => 'POST',
            'uri' => 'entity/product/p-1/files',
            'payload' => [['filename' => 'doc.pdf', 'content' => 'base64']],
        ],
        [
            'method' => 'DELETE',
            'uri' => 'entity/product/p-1/files/file-1',
            'payload' => [],
        ],
    ]);
});

it('supports product store balance routes', function () {
    $this->client->willRespond('GET', 'entity/product/p-1/storebalances', [
        'rows' => [['id' => 'sb-1', 'quantity' => 5]],
    ]);
    $this->client->willRespond('POST', 'entity/product/p-1/storebalances', [
        'id' => 'sb-1',
        'quantity' => 5,
    ]);
    $this->client->willRespond('GET', 'entity/product/p-1/storebalances/sb-1', [
        'id' => 'sb-1',
        'quantity' => 5,
    ]);
    $this->client->willRespond('PUT', 'entity/product/p-1/storebalances/sb-1', [
        'id' => 'sb-1',
        'quantity' => 7,
    ]);

    $list = $this->api->getProductStoreBalances('p-1');
    $created = $this->api->createProductStoreBalance('p-1', new StoreBalanceDto(
        store: ['meta' => ['href' => 'https://example.test/store-1']],
        quantity: 5,
    ));
    $found = $this->api->getProductStoreBalanceById('p-1', 'sb-1');
    $updated = $this->api->updateProductStoreBalance('p-1', 'sb-1', new StoreBalanceDto(quantity: 7));
    $this->api->deleteProductStoreBalance('p-1', 'sb-1');
    $this->api->deleteProductStoreBalances('p-1', new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/sb-1', type: 'minimumstock')),
    ]));

    expect($list)->toBeInstanceOf(StoreBalanceListDto::class);
    expect($created->quantity)->toBe(5.0);
    expect($found)->toBeInstanceOf(StoreBalanceDto::class);
    expect($updated->quantity)->toBe(7.0);
    expect($this->client->calls)->toBe([
        [
            'method' => 'GET',
            'uri' => 'entity/product/p-1/storebalances',
            'payload' => ['limit' => 1000, 'offset' => 0],
        ],
        [
            'method' => 'POST',
            'uri' => 'entity/product/p-1/storebalances',
            'payload' => ['store' => ['meta' => ['href' => 'https://example.test/store-1']], 'quantity' => 5.0],
        ],
        [
            'method' => 'GET',
            'uri' => 'entity/product/p-1/storebalances/sb-1',
            'payload' => [],
        ],
        [
            'method' => 'PUT',
            'uri' => 'entity/product/p-1/storebalances/sb-1',
            'payload' => ['quantity' => 7.0],
        ],
        [
            'method' => 'DELETE',
            'uri' => 'entity/product/p-1/storebalances/sb-1',
            'payload' => [],
        ],
        [
            'method' => 'POST',
            'uri' => 'entity/product/p-1/storebalances/delete',
            'payload' => [
                ['meta' => ['href' => 'https://example.test/sb-1', 'type' => 'minimumstock']],
            ],
        ],
    ]);
});
