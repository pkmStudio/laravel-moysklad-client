<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\BundlesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs\BundleComponentDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs\BundleComponentListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs\BundleDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs\BundleListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\Filters\BundleFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new BundlesApi($this->client);
});

it('gets bundles using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/bundle', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'b-1', 'name' => 'Комплект', 'article' => 'KIT-1']],
    ]);

    $result = $this->api->getBundles(
        filter: BundleFilter::make()->article('KIT-1')->archived(false),
    );

    expect($result)->toBeInstanceOf(BundleListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(BundleDto::class);
    expect($result->rows->all()[0]->article)->toBe('KIT-1');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/bundle',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'article=KIT-1;archived=false'],
    ]);
});

it('hydrates the bundle dto shape without losing unknown fields', function () {
    $bundle = BundleDto::fromArray([
        'id' => 'b-1',
        'name' => 'Комплект',
        'article' => 'KIT-1',
        'overhead' => ['value' => 100],
        'components' => ['rows' => [['quantity' => 2]]],
        'salePrices' => [['value' => 1500]],
        'unknownField' => 'kept',
    ]);

    expect($bundle->article)->toBe('KIT-1');
    expect($bundle->overhead['value'])->toBe(100);
    expect($bundle->components['rows'][0]['quantity'])->toBe(2);
    expect($bundle->salePrices[0]['value'])->toBe(1500);
    expect($bundle->toArray()['unknownField'])->toBe('kept');
});

it('gets a bundle by id', function () {
    $this->client->willRespond('GET', 'entity/bundle/b-1', [
        'id' => 'b-1',
        'name' => 'Комплект',
    ]);

    $bundle = $this->api->getBundleById('b-1', expand: 'components');

    expect($bundle)->toBeInstanceOf(BundleDto::class);
    expect($bundle->id)->toBe('b-1');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/bundle/b-1',
        'payload' => ['expand' => 'components'],
    ]);
});

it('creates a bundle from dto', function () {
    $this->client->willRespond('POST', 'entity/bundle', [
        'id' => 'b-1',
        'name' => 'Комплект',
        'article' => 'KIT-1',
    ]);

    $created = $this->api->createBundle(new BundleDto(
        name: 'Комплект',
        article: 'KIT-1',
        components: ['rows' => [['quantity' => 2]]],
    ));

    expect($created)->toBeInstanceOf(BundleDto::class);
    expect($created->id)->toBe('b-1');
    expect($this->client->calls[0])->toBe([
        'method' => 'POST',
        'uri' => 'entity/bundle',
        'payload' => [
            'name' => 'Комплект',
            'article' => 'KIT-1',
            'components' => ['rows' => [['quantity' => 2]]],
        ],
    ]);
});

it('updates and deletes a bundle', function () {
    $this->client->willRespond('PUT', 'entity/bundle/b-1', [
        'id' => 'b-1',
        'archived' => true,
    ]);

    $updated = $this->api->updateBundle('b-1', new BundleDto(archived: true));
    $this->api->deleteBundle('b-1');

    expect($updated->archived)->toBeTrue();
    expect($this->client->calls[0])->toBe([
        'method' => 'PUT',
        'uri' => 'entity/bundle/b-1',
        'payload' => ['archived' => true],
    ]);
    expect($this->client->calls[1])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/bundle/b-1',
        'payload' => [],
    ]);
});

it('creates and deletes bundles in batch', function () {
    $this->client->willRespond('POST', 'entity/bundle/batch', [
        ['id' => 'b-1', 'name' => 'One'],
        ['id' => 'b-2', 'name' => 'Two'],
    ]);
    $this->client->willRespond('POST', 'entity/bundle/delete', [
        ['meta' => ['href' => 'https://example.test/b-1', 'type' => 'bundle']],
    ]);

    $created = $this->api->createBundlesBatch(new MoySkladDtoCollection([
        new BundleDto(name: 'One'),
        new BundleDto(name: 'Two'),
    ]));
    $deleted = $this->api->deleteBundlesBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/b-1', type: 'bundle')),
    ]));

    expect($created)->toHaveCount(2);
    expect($created->all()[0])->toBeInstanceOf(BundleDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'POST',
        'uri' => 'entity/bundle/batch',
        'payload' => [
            ['name' => 'One'],
            ['name' => 'Two'],
        ],
    ]);
    expect($this->client->calls[1])->toBe([
        'method' => 'POST',
        'uri' => 'entity/bundle/delete',
        'payload' => [
            ['meta' => ['href' => 'https://example.test/b-1', 'type' => 'bundle']],
        ],
    ]);
});

it('supports bundle component routes', function () {
    $this->client->willRespond('GET', 'entity/bundle/b-1/components', [
        'rows' => [['id' => 'c-1', 'quantity' => 2]],
    ]);
    $this->client->willRespond('POST', 'entity/bundle/b-1/components', [
        ['id' => 'c-1', 'quantity' => 2],
    ]);
    $this->client->willRespond('GET', 'entity/bundle/b-1/components/c-1', [
        'id' => 'c-1',
        'quantity' => 2,
    ]);
    $this->client->willRespond('PUT', 'entity/bundle/b-1/components/c-1', [
        'id' => 'c-1',
        'quantity' => 3,
    ]);

    $list = $this->api->getBundleComponents('b-1');
    $created = $this->api->createBundleComponent('b-1', new BundleComponentDto(
        quantity: 2,
        assortment: ['meta' => ['href' => 'https://example.test/product/p-1']],
    ));
    $found = $this->api->getBundleComponentById('b-1', 'c-1');
    $updated = $this->api->updateBundleComponent('b-1', 'c-1', new BundleComponentDto(quantity: 3));
    $this->api->deleteBundleComponent('b-1', 'c-1');
    $this->api->deleteBundleComponentsBatch('b-1', new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/c-1', type: 'bundlecomponent')),
    ]));

    expect($list)->toBeInstanceOf(BundleComponentListDto::class);
    expect($list->rows->all()[0])->toBeInstanceOf(BundleComponentDto::class);
    expect($created->all()[0])->toBeInstanceOf(BundleComponentDto::class);
    expect($found)->toBeInstanceOf(BundleComponentDto::class);
    expect($updated->quantity)->toBe(3.0);
    expect($this->client->calls)->toBe([
        [
            'method' => 'GET',
            'uri' => 'entity/bundle/b-1/components',
            'payload' => ['limit' => 1000, 'offset' => 0],
        ],
        [
            'method' => 'POST',
            'uri' => 'entity/bundle/b-1/components',
            'payload' => [
                'quantity' => 2.0,
                'assortment' => ['meta' => ['href' => 'https://example.test/product/p-1']],
            ],
        ],
        [
            'method' => 'GET',
            'uri' => 'entity/bundle/b-1/components/c-1',
            'payload' => [],
        ],
        [
            'method' => 'PUT',
            'uri' => 'entity/bundle/b-1/components/c-1',
            'payload' => ['quantity' => 3.0],
        ],
        [
            'method' => 'DELETE',
            'uri' => 'entity/bundle/b-1/components/c-1',
            'payload' => [],
        ],
        [
            'method' => 'POST',
            'uri' => 'entity/bundle/b-1/components/delete',
            'payload' => [
                ['meta' => ['href' => 'https://example.test/c-1', 'type' => 'bundlecomponent']],
            ],
        ],
    ]);
});

it('supports creating multiple bundle components', function () {
    $this->client->willRespond('POST', 'entity/bundle/b-1/components', [
        ['id' => 'c-1', 'quantity' => 2],
        ['id' => 'c-2', 'quantity' => 1],
    ]);

    $created = $this->api->createBundleComponents('b-1', new MoySkladDtoCollection([
        new BundleComponentDto(quantity: 2),
        new BundleComponentDto(quantity: 1),
    ]));

    expect($created)->toHaveCount(2);
    expect($this->client->calls[0])->toBe([
        'method' => 'POST',
        'uri' => 'entity/bundle/b-1/components',
        'payload' => [
            ['quantity' => 2.0],
            ['quantity' => 1.0],
        ],
    ]);
});

it('exposes bundles api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->bundlesApi())->toBeInstanceOf(BundlesApi::class);
});
