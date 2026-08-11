<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Stores;

use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreMetadataDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreSlotDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreSlotListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreZoneDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs\StoreZoneListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class StoresApi
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список складов.
     *
     * Шаги:
     * 1. Собирает query-параметры списка.
     * 2. Выполняет `GET entity/store`.
     * 3. Возвращает `StoreListDto`.
     */
    public function getStores(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): StoreListDto {
        return StoreListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Store->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Получает склад по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/store/{id}`.
     * 2. Передает `expand`, если он задан.
     * 3. Возвращает `StoreDto`.
     */
    public function getStoreById(string $id, ?string $expand = null): StoreDto
    {
        return StoreDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Store->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает склад.
     *
     * Шаги:
     * 1. Принимает `StoreDto`.
     * 2. Выполняет `POST entity/store`.
     * 3. Возвращает созданный склад как `StoreDto`.
     */
    public function createStore(StoreDto $store, ?string $expand = null): StoreDto
    {
        return StoreDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Store->endpoint(),
            $store,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет склады пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `StoreDto`.
     * 2. Выполняет `POST entity/store/batch`.
     * 3. Возвращает коллекцию `StoreDto`.
     *
     * @return MoySkladDtoCollection<StoreDto>
     */
    public function createStoresBatch(MoySkladDtoCollection $stores, ?string $expand = null): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(StoreDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Store->endpoint().'/batch',
            $stores,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет склад по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/store/{id}`.
     * 2. Выполняет `PUT entity/store/{id}`.
     * 3. Возвращает обновленный склад как `StoreDto`.
     */
    public function updateStore(string $id, StoreDto $store, ?string $expand = null): StoreDto
    {
        return StoreDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Store->endpoint()."/{$id}",
            $store,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет склад по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/store/{id}`.
     * 2. Выполняет `DELETE entity/store/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteStore(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Store->endpoint()."/{$id}"));
    }

    /**
     * Удаляет склады пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` складов.
     * 2. Выполняет `POST entity/store/delete`.
     * 3. Возвращает результаты удаления.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteStoresBatch(MoySkladDtoCollection $stores): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Store->endpoint().'/delete',
            $stores,
        ))->array());
    }

    /**
     * Получает metadata складов.
     *
     * Шаги:
     * 1. Выполняет `GET entity/store/metadata`.
     * 2. Передает `expand`, если он задан.
     * 3. Возвращает `StoreMetadataDto`.
     */
    public function getStoreMetadata(?string $expand = null): StoreMetadataDto
    {
        return StoreMetadataDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Store->endpoint().'/metadata',
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает metadata доп. полей складов.
     *
     * Шаги:
     * 1. Передает параметры пагинации.
     * 2. Выполняет `GET entity/store/metadata/attributes`.
     * 3. Возвращает `AttributeMetaInfoListDto`.
     */
    public function getStoreMetadataAttribute(int $limit = 1000, int $offset = 0): AttributeMetaInfoListDto
    {
        return AttributeMetaInfoListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Store->endpoint().'/metadata/attributes',
            $this->query(['limit' => $limit, 'offset' => $offset]),
        ))->array());
    }

    /**
     * Получает metadata доп. полей складов.
     *
     * Шаги:
     * 1. Оставляет прежнее plural-имя для совместимости.
     * 2. Делегирует вызов методу `getStoreMetadataAttribute`.
     * 3. Возвращает `AttributeMetaInfoListDto`.
     */
    public function getStoreMetadataAttributes(int $limit = 1000, int $offset = 0): AttributeMetaInfoListDto
    {
        return $this->getStoreMetadataAttribute($limit, $offset);
    }

    /**
     * Создает metadata доп. поле склада.
     *
     * Шаги:
     * 1. Принимает `AttributeMetaInfoDto`.
     * 2. Выполняет `POST entity/store/metadata/attributes`.
     * 3. Возвращает созданное описание поля.
     */
    public function createStoreMetadataAttribute(AttributeMetaInfoDto $attribute): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Store->endpoint().'/metadata/attributes',
            $attribute,
        ))->array());
    }

    /**
     * Получает metadata доп. поле склада по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в URI.
     * 2. Выполняет `GET entity/store/metadata/attributes/{id}`.
     * 3. Возвращает список/описание поля как `AttributeMetaInfoListDto`.
     */
    public function getStoreMetadataAttributeById(string $id): AttributeMetaInfoListDto
    {
        return AttributeMetaInfoListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Store->endpoint()."/metadata/attributes/{$id}",
        ))->array());
    }

    /**
     * Получает зоны склада.
     *
     * Шаги:
     * 1. Подставляет `$storeId`.
     * 2. Выполняет `GET entity/store/{id}/zones`.
     * 3. Возвращает `StoreZoneListDto`.
     */
    public function getStoreZones(string $storeId): StoreZoneListDto
    {
        return StoreZoneListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Store->endpoint()."/{$storeId}/zones",
        ))->array());
    }

    /**
     * Создает одну зону склада.
     *
     * Шаги:
     * 1. Принимает `StoreZoneDto`.
     * 2. Выполняет `POST entity/store/{id}/zones`.
     * 3. Возвращает коллекцию `StoreZoneDto`.
     *
     * @return MoySkladDtoCollection<StoreZoneDto>
     */
    public function createStoreZone(string $storeId, StoreZoneDto $zone): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(StoreZoneDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Store->endpoint()."/{$storeId}/zones",
            $zone,
        ))->array());
    }

    /**
     * Создает несколько зон склада.
     *
     * Шаги:
     * 1. Принимает коллекцию `StoreZoneDto`.
     * 2. Выполняет `POST entity/store/{id}/zones`.
     * 3. Возвращает коллекцию `StoreZoneDto`.
     *
     * @return MoySkladDtoCollection<StoreZoneDto>
     */
    public function createStoreZones(string $storeId, MoySkladDtoCollection $zones): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(StoreZoneDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Store->endpoint()."/{$storeId}/zones",
            $zones,
        ))->array());
    }

    /**
     * Получает зону склада по ID.
     *
     * Шаги:
     * 1. Подставляет `$storeId` и `$zoneId`.
     * 2. Выполняет `GET entity/store/{id}/zones/{zoneId}`.
     * 3. Возвращает `StoreZoneDto`.
     */
    public function getStoreZoneById(string $storeId, string $zoneId): StoreZoneDto
    {
        return StoreZoneDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Store->endpoint()."/{$storeId}/zones/{$zoneId}",
        ))->array());
    }

    /**
     * Обновляет зону склада.
     *
     * Шаги:
     * 1. Подставляет `$storeId` и `$zoneId`.
     * 2. Выполняет `PUT entity/store/{id}/zones/{zoneId}`.
     * 3. Возвращает `StoreZoneDto`.
     */
    public function updateStoreZone(string $storeId, string $zoneId, StoreZoneDto $zone): StoreZoneDto
    {
        return StoreZoneDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Store->endpoint()."/{$storeId}/zones/{$zoneId}",
            $zone,
        ))->array());
    }

    /**
     * Удаляет зону склада.
     *
     * Шаги:
     * 1. Подставляет `$storeId` и `$zoneId`.
     * 2. Выполняет `DELETE entity/store/{id}/zones/{zoneId}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteStoreZone(string $storeId, string $zoneId): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Store->endpoint()."/{$storeId}/zones/{$zoneId}"));
    }

    /**
     * Удаляет зоны склада пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` зон.
     * 2. Выполняет `POST entity/store/{id}/zones/delete`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteStoreZonesBatch(string $storeId, MoySkladDtoCollection $zones): void
    {
        $this->client->send(MoySkladRequest::post(EntityType::Store->endpoint()."/{$storeId}/zones/delete", $zones));
    }

    /**
     * Получает ячейки склада.
     *
     * Шаги:
     * 1. Подставляет `$storeId`.
     * 2. Выполняет `GET entity/store/{id}/slots`.
     * 3. Возвращает `StoreSlotListDto`.
     */
    public function getStoreSlots(string $storeId): StoreSlotListDto
    {
        return StoreSlotListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Store->endpoint()."/{$storeId}/slots",
        ))->array());
    }

    /**
     * Создает одну ячейку склада.
     *
     * Шаги:
     * 1. Принимает `StoreSlotDto`.
     * 2. Выполняет `POST entity/store/{id}/slots`.
     * 3. Возвращает коллекцию `StoreSlotDto`.
     *
     * @return MoySkladDtoCollection<StoreSlotDto>
     */
    public function createStoreSlot(string $storeId, StoreSlotDto $slot): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(StoreSlotDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Store->endpoint()."/{$storeId}/slots",
            $slot,
        ))->array());
    }

    /**
     * Создает несколько ячеек склада.
     *
     * Шаги:
     * 1. Принимает коллекцию `StoreSlotDto`.
     * 2. Выполняет `POST entity/store/{id}/slots`.
     * 3. Возвращает коллекцию `StoreSlotDto`.
     *
     * @return MoySkladDtoCollection<StoreSlotDto>
     */
    public function createStoreSlots(string $storeId, MoySkladDtoCollection $slots): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(StoreSlotDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Store->endpoint()."/{$storeId}/slots",
            $slots,
        ))->array());
    }

    /**
     * Получает ячейку склада по ID.
     *
     * Шаги:
     * 1. Подставляет `$storeId` и `$slotId`.
     * 2. Выполняет `GET entity/store/{id}/slots/{slotId}`.
     * 3. Возвращает `StoreSlotDto`.
     */
    public function getStoreSlotById(string $storeId, string $slotId): StoreSlotDto
    {
        return StoreSlotDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Store->endpoint()."/{$storeId}/slots/{$slotId}",
        ))->array());
    }

    /**
     * Обновляет ячейку склада.
     *
     * Шаги:
     * 1. Подставляет `$storeId` и `$slotId`.
     * 2. Выполняет `PUT entity/store/{id}/slots/{slotId}`.
     * 3. Возвращает `StoreSlotDto`.
     */
    public function updateStoreSlot(string $storeId, string $slotId, StoreSlotDto $slot): StoreSlotDto
    {
        return StoreSlotDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Store->endpoint()."/{$storeId}/slots/{$slotId}",
            $slot,
        ))->array());
    }

    /**
     * Удаляет ячейку склада.
     *
     * Шаги:
     * 1. Подставляет `$storeId` и `$slotId`.
     * 2. Выполняет `DELETE entity/store/{id}/slots/{slotId}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteStoreSlot(string $storeId, string $slotId): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Store->endpoint()."/{$storeId}/slots/{$slotId}"));
    }

    /**
     * Удаляет ячейки склада пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` ячеек.
     * 2. Выполняет `POST entity/store/{id}/slots/delete`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteStoreSlotsBatch(string $storeId, MoySkladDtoCollection $slots): void
    {
        $this->client->send(MoySkladRequest::post(EntityType::Store->endpoint()."/{$storeId}/slots/delete", $slots));
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    private function query(array $query): array
    {
        return array_filter(array_map(
            static fn (mixed $value): mixed => $value instanceof \Stringable ? (string) $value : $value,
            $query,
        ), static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}
