<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `RetailStores` из Remap 1.2.
 */
final readonly class RetailStoresEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Добавить мастер точку продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailstore/{retailStoreId}/masterRetailStores`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailstore/{retailStoreId}/masterRetailStores` через Laravel transport.
     * 5. Возвращает ответ как `RetailStoreDto`.
     *
     * @param string $retailStoreId Path-параметр `retailStoreId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailStore`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailStoreDto
     */
    public function addMasterRetailStore(string $retailStoreId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailStoreDto
    {
        $response = $this->operation(
            'addMasterRetailStore',
            path: ['retailStoreId' => $retailStoreId],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailStoreDto::class, $response);
    }

    /**
     * Создать точку продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailstore`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailstore` через Laravel transport.
     * 5. Возвращает ответ как `RetailStoreDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailStore`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailStoreDto
     */
    public function createRetailStore(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailStoreDto
    {
        $response = $this->operation(
            'createRetailStore',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailStoreDto::class, $response);
    }

    /**
     * Массовое создание и обновление точек продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailstore/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailstore/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailStore`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createRetailStoresBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createRetailStoresBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить точку продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailstore/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retailstore/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailStore(string $id): array
    {
        $response = $this->operation(
            'deleteRetailStore',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление точек продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailstore/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailstore/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailStore`.
     * @return DeleteRowResultDto
     */
    public function deleteRetailStoresBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteRetailStoresBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить мастер точки продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailstore/{retailStoreId}/masterRetailStores`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/retailstore/{retailStoreId}/masterRetailStores` через Laravel transport.
     * 4. Возвращает ответ как `RetailStoreListDto`.
     *
     * @param string $retailStoreId Path-параметр `retailStoreId`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return RetailStoreListDto
     */
    public function getMasterRetailStores(string $retailStoreId, int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailStoreListDto
    {
        $response = $this->operation(
            'getMasterRetailStores',
            path: ['retailStoreId' => $retailStoreId],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailStoreListDto::class, $response);
    }

    /**
     * Получить точку продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailstore/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/retailstore/{id}` через Laravel transport.
     * 4. Возвращает ответ как `RetailStoreDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailStoreDto
     */
    public function getRetailStoreById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailStoreDto
    {
        $response = $this->operation(
            'getRetailStoreById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailStoreDto::class, $response);
    }

    /**
     * Получить точки продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailstore`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/retailstore` через Laravel transport.
     * 4. Возвращает ответ как `RetailStoreListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return RetailStoreListDto
     */
    public function getRetailStores(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailStoreListDto
    {
        $response = $this->operation(
            'getRetailStores',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailStoreListDto::class, $response);
    }

    /**
     * Изменить точку продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailstore/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retailstore/{id}` через Laravel transport.
     * 5. Возвращает ответ как `RetailStoreDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailStore`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailStoreDto
     */
    public function updateRetailStore(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailStoreDto
    {
        $response = $this->operation(
            'updateRetailStore',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailStoreDto::class, $response);
    }

}
