<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `RetailSalesReturns` из Remap 1.2.
 */
final readonly class RetailSalesReturnsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Розничный возврат.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailsalesreturn` через Laravel transport.
     * 5. Возвращает ответ как `RetailSalesReturnDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailSalesReturn`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailSalesReturnDto
     */
    public function createRetailSalesReturn(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnDto
    {
        $response = $this->operation(
            'createRetailSalesReturn',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnDto::class, $response);
    }

    /**
     * Создать доп. поле Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailsalesreturn/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createRetailSalesReturnMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createRetailSalesReturnMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать и обновить позицию Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/{id}/positions`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailsalesreturn/{id}/positions` через Laravel transport.
     * 5. Возвращает ответ как `RetailSalesReturnPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailSalesReturnPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailSalesReturnPositionDto
     */
    public function createRetailSalesReturnPosition(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnPositionDto
    {
        $response = $this->operation(
            'createRetailSalesReturnPosition',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnPositionDto::class, $response);
    }

    /**
     * Массовое создание и обновление позиций Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/{id}/positions/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailsalesreturn/{id}/positions/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailSalesReturnPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createRetailSalesReturnPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createRetailSalesReturnPositions',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Создать или изменить Розничные возвраты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailsalesreturn/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailSalesReturn`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createRetailSalesReturnsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createRetailSalesReturnsBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить Розничный возврат.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retailsalesreturn/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailSalesReturn(string $id): array
    {
        $response = $this->operation(
            'deleteRetailSalesReturn',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельное доп. поле Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retailsalesreturn/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailSalesReturnMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteRetailSalesReturnMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retailsalesreturn/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailSalesReturnMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteRetailSalesReturnMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить позицию Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `DELETE entity/retailsalesreturn/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function deleteRetailSalesReturnPosition(string $id, string $positionId, ?string $expand = null): array
    {
        $response = $this->operation(
            'deleteRetailSalesReturnPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление позиций Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/{id}/positions/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailsalesreturn/{id}/positions/delete` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailSalesReturnPosition`.
     * @return array<string, mixed>
     */
    public function deleteRetailSalesReturnPositionsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'deleteRetailSalesReturnPositionsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Получить Розничный возврат.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/retailsalesreturn/{id}` через Laravel transport.
     * 4. Возвращает ответ как `RetailSalesReturnDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return RetailSalesReturnDto
     */
    public function getRetailSalesReturnById(string $id, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnDto
    {
        $response = $this->operation(
            'getRetailSalesReturnById',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnDto::class, $response);
    }

    /**
     * Метаданные Розничных возвратов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retailsalesreturn/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @return DocumentMetadataDto
     */
    public function getRetailSalesReturnMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getRetailSalesReturnMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/retailsalesreturn/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getRetailSalesReturnMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getRetailSalesReturnMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retailsalesreturn/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getRetailSalesReturnMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getRetailSalesReturnMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Отдельный статус Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retailsalesreturn/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getRetailSalesReturnMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getRetailSalesReturnMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Получить позицию Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/retailsalesreturn/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `RetailSalesReturnPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return RetailSalesReturnPositionDto
     */
    public function getRetailSalesReturnPositionById(string $id, string $positionId, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnPositionDto
    {
        $response = $this->operation(
            'getRetailSalesReturnPositionById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnPositionDto::class, $response);
    }

    /**
     * Получить позиции Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/{id}/positions`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`, `fields`.
     * 3. Выполняет `GET entity/retailsalesreturn/{id}/positions` через Laravel transport.
     * 4. Возвращает ответ как `RetailSalesReturnPositionListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return RetailSalesReturnPositionListDto
     */
    public function getRetailSalesReturnPositions(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnPositionListDto
    {
        $response = $this->operation(
            'getRetailSalesReturnPositions',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnPositionListDto::class, $response);
    }

    /**
     * Шаблон Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/new`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retailsalesreturn/new` через Laravel transport.
     * 5. Возвращает ответ как `RetailSalesReturnDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `payload`.
     * @return RetailSalesReturnDto
     */
    public function getRetailSalesReturnTemplate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnDto
    {
        $response = $this->operation(
            'getRetailSalesReturnTemplate',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnDto::class, $response);
    }

    /**
     * Получить список Розничных возвратов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `expand`, `fields`.
     * 3. Выполняет `GET entity/retailsalesreturn` через Laravel transport.
     * 4. Возвращает ответ как `RetailSalesReturnListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return RetailSalesReturnListDto
     */
    public function getRetailSalesReturns(int $limit = 1000, int $offset = 0, ?string $search = null, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnListDto
    {
        $response = $this->operation(
            'getRetailSalesReturns',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnListDto::class, $response);
    }

    /**
     * Изменить Розничный возврат.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retailsalesreturn/{id}` через Laravel transport.
     * 5. Возвращает ответ как `RetailSalesReturnDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailSalesReturn`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return RetailSalesReturnDto
     */
    public function updateRetailSalesReturn(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnDto
    {
        $response = $this->operation(
            'updateRetailSalesReturn',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retailsalesreturn/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateRetailSalesReturnMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateRetailSalesReturnMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retailsalesreturn/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateRetailSalesReturnMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateRetailSalesReturnMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Изменить позицию Розничного возврата.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailsalesreturn/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retailsalesreturn/{id}/positions/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `RetailSalesReturnPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailSalesReturnPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return RetailSalesReturnPositionDto
     */
    public function updateRetailSalesReturnPosition(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnPositionDto
    {
        $response = $this->operation(
            'updateRetailSalesReturnPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailSalesReturnPositionDto::class, $response);
    }

}
