<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\StoresApi;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreMetadataDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreSlotDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreSlotListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreZoneDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreZoneListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\Filters\StoreFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new StoresApi($this->client);
});

it('gets stores using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/store', [
        'rows' => [['id' => 'store-1', 'name' => 'Основной']],
    ]);

    $result = $this->api->getStores(filter: StoreFilter::make()->name('Основной')->archived(false));

    expect($result)->toBeInstanceOf(StoreListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(StoreDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/store',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=Основной;archived=false'],
    ]);
});

it('hydrates the store dto shape without losing unknown fields', function () {
    $store = StoreDto::fromArray([
        'name' => 'Основной',
        'address' => 'Москва',
        'addressFull' => ['city' => 'Москва'],
        'zones' => ['rows' => [['name' => 'A']]],
        'unknownField' => 'kept',
    ]);

    expect($store->address)->toBe('Москва');
    expect($store->addressFull['city'])->toBe('Москва');
    expect($store->zones['rows'][0]['name'])->toBe('A');
    expect($store->toArray()['unknownField'])->toBe('kept');
});

it('supports store crud and batch routes', function () {
    $this->client->willRespond('GET', 'entity/store/store-1', ['id' => 'store-1', 'name' => 'Основной']);
    $this->client->willRespond('POST', 'entity/store', ['id' => 'store-1', 'name' => 'Основной']);
    $this->client->willRespond('PUT', 'entity/store/store-1', ['id' => 'store-1', 'archived' => true]);
    $this->client->willRespond('POST', 'entity/store/batch', [['id' => 'store-1', 'name' => 'Основной']]);
    $this->client->willRespond('POST', 'entity/store/delete', [
        ['meta' => ['href' => 'https://example.test/store-1', 'type' => 'store']],
    ]);

    $found = $this->api->getStoreById('store-1');
    $created = $this->api->createStore(new StoreDto(name: 'Основной', address: 'Москва'));
    $updated = $this->api->updateStore('store-1', new StoreDto(archived: true));
    $batch = $this->api->createStoresBatch(new MoySkladDtoCollection([new StoreDto(name: 'Основной')]));
    $deleted = $this->api->deleteStoresBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/store-1', type: 'store')),
    ]));
    $this->api->deleteStore('store-1');

    expect($found)->toBeInstanceOf(StoreDto::class);
    expect($created->name)->toBe('Основной');
    expect($updated->archived)->toBeTrue();
    expect($batch->all()[0])->toBeInstanceOf(StoreDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('supports store metadata attribute routes', function () {
    $this->client->willRespond('GET', 'entity/store/metadata', [
        'createShared' => true,
        'attributes' => ['rows' => [['id' => 'attr-1', 'name' => 'Класс']]],
    ]);
    $this->client->willRespond('GET', 'entity/store/metadata/attributes', [
        'rows' => [['id' => 'attr-1', 'name' => 'Класс']],
    ]);
    $this->client->willRespond('POST', 'entity/store/metadata/attributes', [
        'id' => 'attr-1',
        'name' => 'Класс',
    ]);
    $this->client->willRespond('GET', 'entity/store/metadata/attributes/attr-1', [
        'rows' => [['id' => 'attr-1', 'name' => 'Класс']],
    ]);

    $metadata = $this->api->getStoreMetadata();
    $attributes = $this->api->getStoreMetadataAttribute();
    $created = $this->api->createStoreMetadataAttribute(new AttributeMetaInfoDto(name: 'Класс', type: 'string'));
    $found = $this->api->getStoreMetadataAttributeById('attr-1');

    expect($metadata)->toBeInstanceOf(StoreMetadataDto::class);
    expect($metadata->attributes?->rows->all()[0])->toBeInstanceOf(AttributeMetaInfoDto::class);
    expect($attributes)->toBeInstanceOf(AttributeMetaInfoListDto::class);
    expect($created)->toBeInstanceOf(AttributeMetaInfoDto::class);
    expect($found->rows->all()[0])->toBeInstanceOf(AttributeMetaInfoDto::class);
});

it('keeps the plural store metadata attributes method as a compatibility alias', function () {
    $this->client->willRespond('GET', 'entity/store/metadata/attributes', [
        'rows' => [['id' => 'attr-1', 'name' => 'Класс']],
    ]);

    $attributes = $this->api->getStoreMetadataAttributes();

    expect($attributes)->toBeInstanceOf(AttributeMetaInfoListDto::class);
    expect($attributes->rows->all()[0])->toBeInstanceOf(AttributeMetaInfoDto::class);
});

it('supports store zones routes', function () {
    $this->client->willRespond('GET', 'entity/store/store-1/zones', ['rows' => [['id' => 'zone-1', 'name' => 'A']]]);
    $this->client->willRespond('POST', 'entity/store/store-1/zones', [['id' => 'zone-1', 'name' => 'A']]);
    $this->client->willRespond('GET', 'entity/store/store-1/zones/zone-1', ['id' => 'zone-1', 'name' => 'A']);
    $this->client->willRespond('PUT', 'entity/store/store-1/zones/zone-1', ['id' => 'zone-1', 'name' => 'B']);

    $list = $this->api->getStoreZones('store-1');
    $created = $this->api->createStoreZone('store-1', new StoreZoneDto(name: 'A'));
    $found = $this->api->getStoreZoneById('store-1', 'zone-1');
    $updated = $this->api->updateStoreZone('store-1', 'zone-1', new StoreZoneDto(name: 'B'));
    $this->api->deleteStoreZone('store-1', 'zone-1');
    $this->api->deleteStoreZonesBatch('store-1', new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/zone-1', type: 'storezone')),
    ]));

    expect($list)->toBeInstanceOf(StoreZoneListDto::class);
    expect($created->all()[0])->toBeInstanceOf(StoreZoneDto::class);
    expect($found)->toBeInstanceOf(StoreZoneDto::class);
    expect($updated->name)->toBe('B');
});

it('supports store slots routes', function () {
    $this->client->willRespond('GET', 'entity/store/store-1/slots', ['rows' => [['id' => 'slot-1', 'name' => '01']]]);
    $this->client->willRespond('POST', 'entity/store/store-1/slots', [['id' => 'slot-1', 'name' => '01']]);
    $this->client->willRespond('GET', 'entity/store/store-1/slots/slot-1', ['id' => 'slot-1', 'name' => '01']);
    $this->client->willRespond('PUT', 'entity/store/store-1/slots/slot-1', ['id' => 'slot-1', 'name' => '02']);

    $list = $this->api->getStoreSlots('store-1');
    $created = $this->api->createStoreSlot('store-1', new StoreSlotDto(name: '01'));
    $found = $this->api->getStoreSlotById('store-1', 'slot-1');
    $updated = $this->api->updateStoreSlot('store-1', 'slot-1', new StoreSlotDto(name: '02'));
    $this->api->deleteStoreSlot('store-1', 'slot-1');
    $this->api->deleteStoreSlotsBatch('store-1', new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/slot-1', type: 'slot')),
    ]));

    expect($list)->toBeInstanceOf(StoreSlotListDto::class);
    expect($created->all()[0])->toBeInstanceOf(StoreSlotDto::class);
    expect($found)->toBeInstanceOf(StoreSlotDto::class);
    expect($updated->name)->toBe('02');
});

it('exposes stores api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->storesApi())->toBeInstanceOf(StoresApi::class);
});
