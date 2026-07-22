<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `RetailDemands` из Remap 1.2.
 */
final readonly class RetailDemandsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Розничную продажу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildemand` через Laravel transport.
     * 5. Возвращает ответ как `RetailDemandDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDemand`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailDemandDto
     */
    public function createRetailDemand(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandDto
    {
        $response = $this->operation(
            'createRetailDemand',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandDto::class, $response);
    }

    /**
     * Массовое создание и обновление Розничных продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildemand/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDemand`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createRetailDemandBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createRetailDemandBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать доп. поле Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildemand/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createRetailDemandMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createRetailDemandMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать статус Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/metadata/states`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildemand/metadata/states` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function createRetailDemandMetadataState(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'createRetailDemandMetadataState',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Создать и обновить позицию Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/{id}/positions`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildemand/{id}/positions` через Laravel transport.
     * 5. Возвращает ответ как `RetailDemandPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDemandPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailDemandPositionDto
     */
    public function createRetailDemandPosition(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandPositionDto
    {
        $response = $this->operation(
            'createRetailDemandPosition',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandPositionDto::class, $response);
    }

    /**
     * Массовое создание и обновление позиций Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/{id}/positions/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildemand/{id}/positions/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDemandPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createRetailDemandPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createRetailDemandPositions',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить Розничную продажу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retaildemand/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailDemand(string $id): array
    {
        $response = $this->operation(
            'deleteRetailDemand',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление Розничных продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildemand/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDemand`.
     * @return DeleteRowResultDto
     */
    public function deleteRetailDemandBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteRetailDemandBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить отдельное доп. поле Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retaildemand/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailDemandMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteRetailDemandMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retaildemand/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailDemandMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteRetailDemandMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить позицию Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `DELETE entity/retaildemand/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function deleteRetailDemandPosition(string $id, string $positionId, ?string $expand = null): array
    {
        $response = $this->operation(
            'deleteRetailDemandPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление позиций Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/{id}/positions/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildemand/{id}/positions/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDemandPosition`.
     * @return DeleteRowResultDto
     */
    public function deleteRetailDemandPositionsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteRetailDemandPositionsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить Розничную продажу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/retaildemand/{id}` через Laravel transport.
     * 4. Возвращает ответ как `RetailDemandDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return RetailDemandDto
     */
    public function getRetailDemandById(string $id, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandDto
    {
        $response = $this->operation(
            'getRetailDemandById',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandDto::class, $response);
    }

    /**
     * Получить список Розничных продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `expand`, `fields`.
     * 3. Выполняет `GET entity/retaildemand` через Laravel transport.
     * 4. Возвращает ответ как `RetailDemandListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return RetailDemandListDto
     */
    public function getRetailDemandList(int $limit = 1000, int $offset = 0, ?string $search = null, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandListDto
    {
        $response = $this->operation(
            'getRetailDemandList',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandListDto::class, $response);
    }

    /**
     * Метаданные Розничных продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retaildemand/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @return DocumentMetadataDto
     */
    public function getRetailDemandMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getRetailDemandMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/retaildemand/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getRetailDemandMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getRetailDemandMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retaildemand/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getRetailDemandMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getRetailDemandMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Отдельный статус Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retaildemand/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getRetailDemandMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getRetailDemandMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Получить позицию Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/retaildemand/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `RetailDemandPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return RetailDemandPositionDto
     */
    public function getRetailDemandPositionById(string $id, string $positionId, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandPositionDto
    {
        $response = $this->operation(
            'getRetailDemandPositionById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandPositionDto::class, $response);
    }

    /**
     * Получить позиции Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/{id}/positions`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`, `fields`.
     * 3. Выполняет `GET entity/retaildemand/{id}/positions` через Laravel transport.
     * 4. Возвращает ответ как `RetailDemandPositionListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return RetailDemandPositionListDto
     */
    public function getRetailDemandPositions(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandPositionListDto
    {
        $response = $this->operation(
            'getRetailDemandPositions',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandPositionListDto::class, $response);
    }

    /**
     * Шаблон Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/new`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildemand/new` через Laravel transport.
     * 5. Возвращает ответ как `RetailDemandDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `payload`.
     * @return RetailDemandDto
     */
    public function getRetailDemandTemplate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandDto
    {
        $response = $this->operation(
            'getRetailDemandTemplate',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandDto::class, $response);
    }

    /**
     * Изменить Розничную продажу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildemand/{id}` через Laravel transport.
     * 5. Возвращает ответ как `RetailDemandDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDemand`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return RetailDemandDto
     */
    public function updateRetailDemand(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandDto
    {
        $response = $this->operation(
            'updateRetailDemand',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildemand/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateRetailDemandMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateRetailDemandMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildemand/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateRetailDemandMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateRetailDemandMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Изменить позицию Розничной продажи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildemand/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildemand/{id}/positions/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `RetailDemandPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDemandPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return RetailDemandPositionDto
     */
    public function updateRetailDemandPosition(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandPositionDto
    {
        $response = $this->operation(
            'updateRetailDemandPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDemandPositionDto::class, $response);
    }

}
