<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Stores` из Remap 1.2.
 */
final readonly class StoresEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Склад.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/store` через Laravel transport.
     * 5. Возвращает ответ как `StoreDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Store`.
     * @param string|null $expand Query-параметр `expand`.
     * @return StoreDto
     */
    public function createStore(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\StoreDto
    {
        $response = $this->operation(
            'createStore',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreDto::class, $response);
    }

    /**
     * Создать Доп. поле Store.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/store/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createStoreMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createStoreMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать ячейку склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{storeId}/slots`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/store/{storeId}/slots` через Laravel transport.
     * 5. Возвращает ответ как `StoreSlotDto`.
     *
     * @param string $storeId Path-параметр `storeId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `StoreSlot`.
     * @return StoreSlotDto
     */
    public function createStoreSlots(string $storeId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StoreSlotDto
    {
        $response = $this->operation(
            'createStoreSlots',
            path: ['storeId' => $storeId],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreSlotDto::class, $response);
    }

    /**
     * Создать зону склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{storeId}/zones`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/store/{storeId}/zones` через Laravel transport.
     * 5. Возвращает ответ как `StoreZoneDto`.
     *
     * @param string $storeId Path-параметр `storeId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `StoreZone`.
     * @return StoreZoneDto
     */
    public function createStoreZones(string $storeId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StoreZoneDto
    {
        $response = $this->operation(
            'createStoreZones',
            path: ['storeId' => $storeId],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreZoneDto::class, $response);
    }

    /**
     * Массовое создание и обновление Складов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/store/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Store`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createStoresBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createStoresBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить Склад.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/store/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteStore(string $id): array
    {
        $response = $this->operation(
            'deleteStore',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить ячейку склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{storeId}/slots/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/store/{storeId}/slots/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $storeId Path-параметр `storeId`.
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteStoreSlot(string $storeId, string $id): array
    {
        $response = $this->operation(
            'deleteStoreSlot',
            path: ['storeId' => $storeId, 'id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление ячеек склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{storeId}/slots/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/store/{storeId}/slots/delete` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $storeId Path-параметр `storeId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `StoreSlot`.
     * @return array<string, mixed>
     */
    public function deleteStoreSlotsBatch(string $storeId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'deleteStoreSlotsBatch',
            path: ['storeId' => $storeId],
            query: [],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить зону склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{storeId}/zones/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/store/{storeId}/zones/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $storeId Path-параметр `storeId`.
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteStoreZone(string $storeId, string $id): array
    {
        $response = $this->operation(
            'deleteStoreZone',
            path: ['storeId' => $storeId, 'id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление зон склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{storeId}/zones/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/store/{storeId}/zones/delete` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $storeId Path-параметр `storeId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `StoreZone`.
     * @return array<string, mixed>
     */
    public function deleteStoreZonesBatch(string $storeId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'deleteStoreZonesBatch',
            path: ['storeId' => $storeId],
            query: [],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Массовое удаление Складов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/store/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Store`.
     * @return DeleteRowResultDto
     */
    public function deleteStoresBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteStoresBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить Склад.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/store/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StoreDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return StoreDto
     */
    public function getStoreById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\StoreDto
    {
        $response = $this->operation(
            'getStoreById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreDto::class, $response);
    }

    /**
     * Метаданные Складов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/metadata`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/store/metadata` через Laravel transport.
     * 4. Возвращает ответ как `StoreMetadataDto`.
     *
     * @param string|null $expand Query-параметр `expand`.
     * @return StoreMetadataDto
     */
    public function getStoreMetadata(?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\StoreMetadataDto
    {
        $response = $this->operation(
            'getStoreMetadata',
            path: [],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreMetadataDto::class, $response);
    }

    /**
     * Доп. поля Store.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/store/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getStoreMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getStoreMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле Склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/store/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoListDto
     */
    public function getStoreMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getStoreMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Получить ячейку склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{storeId}/slots/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/store/{storeId}/slots/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StoreSlotDto`.
     *
     * @param string $storeId Path-параметр `storeId`.
     * @param string $id Path-параметр `id`.
     * @return StoreSlotDto
     */
    public function getStoreSlotById(string $storeId, string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StoreSlotDto
    {
        $response = $this->operation(
            'getStoreSlotById',
            path: ['storeId' => $storeId, 'id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreSlotDto::class, $response);
    }

    /**
     * Получить ячейки склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{storeId}/slots`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/store/{storeId}/slots` через Laravel transport.
     * 4. Возвращает ответ как `StoreSlotListDto`.
     *
     * @param string $storeId Path-параметр `storeId`.
     * @return StoreSlotListDto
     */
    public function getStoreSlots(string $storeId): \PkmStudio\MoySkladClient\DTOs\Generated\StoreSlotListDto
    {
        $response = $this->operation(
            'getStoreSlots',
            path: ['storeId' => $storeId],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreSlotListDto::class, $response);
    }

    /**
     * Получить зону склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{storeId}/zones/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/store/{storeId}/zones/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StoreZoneDto`.
     *
     * @param string $storeId Path-параметр `storeId`.
     * @param string $id Path-параметр `id`.
     * @return StoreZoneDto
     */
    public function getStoreZoneById(string $storeId, string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StoreZoneDto
    {
        $response = $this->operation(
            'getStoreZoneById',
            path: ['storeId' => $storeId, 'id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreZoneDto::class, $response);
    }

    /**
     * Получить зоны склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{storeId}/zones`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/store/{storeId}/zones` через Laravel transport.
     * 4. Возвращает ответ как `StoreZoneListDto`.
     *
     * @param string $storeId Path-параметр `storeId`.
     * @return StoreZoneListDto
     */
    public function getStoreZones(string $storeId): \PkmStudio\MoySkladClient\DTOs\Generated\StoreZoneListDto
    {
        $response = $this->operation(
            'getStoreZones',
            path: ['storeId' => $storeId],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreZoneListDto::class, $response);
    }

    /**
     * Получить Склады.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/store` через Laravel transport.
     * 4. Возвращает ответ как `StoreListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return StoreListDto
     */
    public function getStores(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\StoreListDto
    {
        $response = $this->operation(
            'getStores',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreListDto::class, $response);
    }

    /**
     * Изменить Склад.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/store/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StoreDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Store`.
     * @param string|null $expand Query-параметр `expand`.
     * @return StoreDto
     */
    public function updateStore(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\StoreDto
    {
        $response = $this->operation(
            'updateStore',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreDto::class, $response);
    }

    /**
     * Изменить ячейку склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{storeId}/slots/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/store/{storeId}/slots/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StoreSlotDto`.
     *
     * @param string $storeId Path-параметр `storeId`.
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `StoreSlot`.
     * @return StoreSlotDto
     */
    public function updateStoreSlot(string $storeId, string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StoreSlotDto
    {
        $response = $this->operation(
            'updateStoreSlot',
            path: ['storeId' => $storeId, 'id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreSlotDto::class, $response);
    }

    /**
     * Изменить зону склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/store/{storeId}/zones/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/store/{storeId}/zones/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StoreZoneDto`.
     *
     * @param string $storeId Path-параметр `storeId`.
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `StoreZone`.
     * @return StoreZoneDto
     */
    public function updateStoreZone(string $storeId, string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StoreZoneDto
    {
        $response = $this->operation(
            'updateStoreZone',
            path: ['storeId' => $storeId, 'id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreZoneDto::class, $response);
    }

}
