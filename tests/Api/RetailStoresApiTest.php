<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\Contracts\RetailStoresApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\DTOs\RetailStoreDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\DTOs\RetailStoreListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\Filters\RetailStoreFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\RetailStoresApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new RetailStoresApi($this->client);
});

it('gets retail stores using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/retailstore', [
        'rows' => [['id' => 'retail-1', 'name' => 'Касса 1', 'active' => true]],
    ]);

    $result = $this->api->getRetailStores(
        limit: 100,
        search: 'Касса',
        filter: RetailStoreFilter::make()
            ->name('Касса 1')
            ->active(true)
            ->store('https://example.test/store-1'),
        expand: 'store,organization',
        order: 'name,asc',
    );

    expect($result)->toBeInstanceOf(RetailStoreListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(RetailStoreDto::class);
    expect($result->rows->all()[0]->active)->toBeTrue();
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/retailstore',
        'payload' => [
            'limit' => 100,
            'offset' => 0,
            'search' => 'Касса',
            'filter' => 'name=Касса 1;active=true;store=https://example.test/store-1',
            'expand' => 'store,organization',
            'order' => 'name,asc',
        ],
    ]);
});

it('hydrates the retail store dto shape without losing unknown fields', function () {
    $retailStore = RetailStoreDto::fromArray([
        'meta' => ['href' => 'https://example.test/retail-1', 'type' => 'retailstore'],
        'id' => 'retail-1',
        'accountId' => 'account-1',
        'name' => 'Касса 1',
        'active' => true,
        'addressFull' => ['city' => 'Москва'],
        'organization' => ['meta' => ['href' => 'https://example.test/org-1', 'type' => 'organization']],
        'store' => ['meta' => ['href' => 'https://example.test/store-1', 'type' => 'store']],
        'environment' => ['software' => ['name' => 'POS']],
        'state' => ['lastCheckMoment' => '2026-07-23 12:00:00'],
        'defaultTaxSystem' => 'GENERAL_TAX_SYSTEM',
        'fiscalType' => 'STANDARD',
        'allowCreateProducts' => false,
        'discountMaxPercent' => 20,
        'createAgentsTags' => ['new', 2026],
        'customerOrderStates' => [['meta' => ['type' => 'state']]],
        'receiptTemplate' => ['header' => 'Спасибо'],
        'bankPercent' => 1.5,
        'qrAcquire' => ['meta' => ['type' => 'counterparty']],
        'unknownField' => 'kept',
    ]);

    expect($retailStore->meta)->toBeInstanceOf(MetaDto::class);
    expect($retailStore->addressFull['city'])->toBe('Москва');
    expect($retailStore->createAgentsTags)->toBe(['new', '2026']);
    expect($retailStore->discountMaxPercent)->toBe(20);
    expect($retailStore->toArray()['unknownField'])->toBe('kept');
});

it('supports retail store crud and batch routes', function () {
    $this->client->willRespond('GET', 'entity/retailstore/retail-1', ['id' => 'retail-1', 'name' => 'Касса 1']);
    $this->client->willRespond('POST', 'entity/retailstore', ['id' => 'retail-1', 'name' => 'Касса 1']);
    $this->client->willRespond('POST', 'entity/retailstore/batch', [['id' => 'retail-1', 'name' => 'Касса 1']]);
    $this->client->willRespond('PUT', 'entity/retailstore/retail-1', ['id' => 'retail-1', 'active' => false]);
    $this->client->willRespond('POST', 'entity/retailstore/delete', [
        ['meta' => ['href' => 'https://example.test/retail-1', 'type' => 'retailstore']],
    ]);

    $found = $this->api->getRetailStoreById('retail-1', expand: 'store');
    $created = $this->api->createRetailStore(new RetailStoreDto(
        name: 'Касса 1',
        active: true,
        organization: ['meta' => ['href' => 'https://example.test/org-1', 'type' => 'organization']],
        store: ['meta' => ['href' => 'https://example.test/store-1', 'type' => 'store']],
    ));
    $batch = $this->api->createRetailStoresBatch(new MoySkladDtoCollection([
        new RetailStoreDto(name: 'Касса 1'),
    ]));
    $updated = $this->api->updateRetailStore('retail-1', new RetailStoreDto(active: false));
    $this->api->deleteRetailStore('retail-1');
    $deleted = $this->api->deleteRetailStoresBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/retail-1', type: 'retailstore')),
    ]));

    expect($found)->toBeInstanceOf(RetailStoreDto::class);
    expect($created->name)->toBe('Касса 1');
    expect($batch->all()[0])->toBeInstanceOf(RetailStoreDto::class);
    expect($updated->active)->toBeFalse();
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('supports master retail store routes', function () {
    $this->client->willRespond('GET', 'entity/retailstore/retail-1/masterRetailStores', [
        'rows' => [['id' => 'master-1', 'name' => 'Мастер']],
    ]);
    $this->client->willRespond('POST', 'entity/retailstore/retail-1/masterRetailStores', [
        'id' => 'master-1',
        'name' => 'Мастер',
    ]);

    $list = $this->api->getMasterRetailStores(
        'retail-1',
        limit: 100,
        filter: RetailStoreFilter::make()->shared(true),
        expand: 'store',
    );
    $added = $this->api->addMasterRetailStore('retail-1', new RetailStoreDto(id: 'master-1'), expand: 'store');

    expect($list)->toBeInstanceOf(RetailStoreListDto::class);
    expect($list->rows->all()[0])->toBeInstanceOf(RetailStoreDto::class);
    expect($added)->toBeInstanceOf(RetailStoreDto::class);
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/retailstore/retail-1/masterRetailStores', 'payload' => [
            'limit' => 100,
            'offset' => 0,
            'filter' => 'shared=true',
            'expand' => 'store',
        ]],
        ['method' => 'POST', 'uri' => 'entity/retailstore/retail-1/masterRetailStores', 'payload' => [
            'id' => 'master-1',
        ]],
    ]);
});

it('exposes retail stores api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->retailStoresApi())->toBeInstanceOf(RetailStoresApi::class);
    expect($sdk->retailStoresApi())->toBeInstanceOf(RetailStoresApiInterface::class);
});
