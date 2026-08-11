<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Stores\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreMetadataDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreSlotDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreSlotListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreZoneDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreZoneListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/stores`.
 */
interface StoresApiInterface extends MoySkladApiInterface
{
    /**
     * См. StoresApi::getStores().
     */
    public function getStores(int $limit = 1000, int $offset = 0, ?string $search = null, \Stringable|string|null $filter = null, ?string $expand = null, ?string $order = null): StoreListDto;

    /**
     * См. StoresApi::getStoreById().
     */
    public function getStoreById(string $id, ?string $expand = null): StoreDto;

    /**
     * См. StoresApi::createStore().
     */
    public function createStore(StoreDto $store, ?string $expand = null): StoreDto;

    /**
     * См. StoresApi::createStoresBatch().
     */
    public function createStoresBatch(MoySkladDtoCollection $stores, ?string $expand = null): MoySkladDtoCollection;

    /**
     * См. StoresApi::updateStore().
     */
    public function updateStore(string $id, StoreDto $store, ?string $expand = null): StoreDto;

    /**
     * См. StoresApi::deleteStore().
     */
    public function deleteStore(string $id): void;

    /**
     * См. StoresApi::deleteStoresBatch().
     */
    public function deleteStoresBatch(MoySkladDtoCollection $stores): MoySkladDtoCollection;

    /**
     * См. StoresApi::getStoreMetadata().
     */
    public function getStoreMetadata(?string $expand = null): StoreMetadataDto;

    /**
     * См. StoresApi::getStoreMetadataAttributes().
     */
    public function getStoreMetadataAttributes(int $limit = 1000, int $offset = 0): AttributeMetaInfoListDto;

    /**
     * См. StoresApi::createStoreMetadataAttribute().
     */
    public function createStoreMetadataAttribute(AttributeMetaInfoDto $attribute): AttributeMetaInfoDto;

    /**
     * См. StoresApi::getStoreMetadataAttributeById().
     */
    public function getStoreMetadataAttributeById(string $id): AttributeMetaInfoListDto;

    /**
     * См. StoresApi::getStoreZones().
     */
    public function getStoreZones(string $storeId): StoreZoneListDto;

    /**
     * См. StoresApi::createStoreZone().
     */
    public function createStoreZone(string $storeId, StoreZoneDto $zone): MoySkladDtoCollection;

    /**
     * См. StoresApi::createStoreZones().
     */
    public function createStoreZones(string $storeId, MoySkladDtoCollection $zones): MoySkladDtoCollection;

    /**
     * См. StoresApi::getStoreZoneById().
     */
    public function getStoreZoneById(string $storeId, string $zoneId): StoreZoneDto;

    /**
     * См. StoresApi::updateStoreZone().
     */
    public function updateStoreZone(string $storeId, string $zoneId, StoreZoneDto $zone): StoreZoneDto;

    /**
     * См. StoresApi::deleteStoreZone().
     */
    public function deleteStoreZone(string $storeId, string $zoneId): void;

    /**
     * См. StoresApi::deleteStoreZonesBatch().
     */
    public function deleteStoreZonesBatch(string $storeId, MoySkladDtoCollection $zones): void;

    /**
     * См. StoresApi::getStoreSlots().
     */
    public function getStoreSlots(string $storeId): StoreSlotListDto;

    /**
     * См. StoresApi::createStoreSlot().
     */
    public function createStoreSlot(string $storeId, StoreSlotDto $slot): MoySkladDtoCollection;

    /**
     * См. StoresApi::createStoreSlots().
     */
    public function createStoreSlots(string $storeId, MoySkladDtoCollection $slots): MoySkladDtoCollection;

    /**
     * См. StoresApi::getStoreSlotById().
     */
    public function getStoreSlotById(string $storeId, string $slotId): StoreSlotDto;

    /**
     * См. StoresApi::updateStoreSlot().
     */
    public function updateStoreSlot(string $storeId, string $slotId, StoreSlotDto $slot): StoreSlotDto;

    /**
     * См. StoresApi::deleteStoreSlot().
     */
    public function deleteStoreSlot(string $storeId, string $slotId): void;

    /**
     * См. StoresApi::deleteStoreSlotsBatch().
     */
    public function deleteStoreSlotsBatch(string $storeId, MoySkladDtoCollection $slots): void;
}
