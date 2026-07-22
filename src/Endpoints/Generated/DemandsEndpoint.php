<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Demands` из Remap 1.2.
 */
final readonly class DemandsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Отгрузку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/demand` через Laravel transport.
     * 5. Возвращает ответ как `DemandDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Demand`.
     * @param string|null $expand Query-параметр `expand`.
     * @return DemandDto
     */
    public function createDemand(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\DemandDto
    {
        $response = $this->operation(
            'createDemand',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DemandDto::class, $response);
    }

    /**
     * Массовое создание и обновление Отгрузок.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/demand/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Demand`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createDemandBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createDemandBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать доп. поле Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/demand/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createDemandMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createDemandMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать и обновить позицию Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/{id}/positions`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/demand/{id}/positions` через Laravel transport.
     * 5. Возвращает ответ как `DemandPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `DemandPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return DemandPositionDto
     */
    public function createDemandPosition(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\DemandPositionDto
    {
        $response = $this->operation(
            'createDemandPosition',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DemandPositionDto::class, $response);
    }

    /**
     * Массовое создание и обновление позиций Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/{id}/positions/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/demand/{id}/positions/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `DemandPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createDemandPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createDemandPositions',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить Отгрузку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/demand/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteDemand(string $id): array
    {
        $response = $this->operation(
            'deleteDemand',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление Отгрузок.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/demand/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Demand`.
     * @return DeleteRowResultDto
     */
    public function deleteDemandBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteDemandBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить отдельное доп. поле Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/demand/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteDemandMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteDemandMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/demand/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteDemandMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteDemandMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить позицию Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `DELETE entity/demand/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function deleteDemandPosition(string $id, string $positionId, ?string $expand = null): array
    {
        $response = $this->operation(
            'deleteDemandPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление позиций Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/{id}/positions/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/demand/{id}/positions/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `DemandPosition`.
     * @return DeleteRowResultDto
     */
    public function deleteDemandPositionsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteDemandPositionsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить Отгрузку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/demand/{id}` через Laravel transport.
     * 4. Возвращает ответ как `DemandDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return DemandDto
     */
    public function getDemandById(string $id, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\DemandDto
    {
        $response = $this->operation(
            'getDemandById',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DemandDto::class, $response);
    }

    /**
     * Получить список Отгрузок.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `expand`, `fields`.
     * 3. Выполняет `GET entity/demand` через Laravel transport.
     * 4. Возвращает ответ как `DemandListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return DemandListDto
     */
    public function getDemandList(int $limit = 1000, int $offset = 0, ?string $search = null, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\DemandListDto
    {
        $response = $this->operation(
            'getDemandList',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DemandListDto::class, $response);
    }

    /**
     * Метаданные Отгрузок.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/demand/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @return DocumentMetadataDto
     */
    public function getDemandMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getDemandMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/demand/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getDemandMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getDemandMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/demand/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getDemandMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getDemandMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Отдельный статус Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/demand/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getDemandMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getDemandMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Получить позицию Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/demand/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `DemandPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return DemandPositionDto
     */
    public function getDemandPositionById(string $id, string $positionId, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\DemandPositionDto
    {
        $response = $this->operation(
            'getDemandPositionById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DemandPositionDto::class, $response);
    }

    /**
     * Получить позиции Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/{id}/positions`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`, `fields`.
     * 3. Выполняет `GET entity/demand/{id}/positions` через Laravel transport.
     * 4. Возвращает ответ как `DemandPositionListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return DemandPositionListDto
     */
    public function getDemandPositions(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\DemandPositionListDto
    {
        $response = $this->operation(
            'getDemandPositions',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DemandPositionListDto::class, $response);
    }

    /**
     * Шаблон Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/new`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/demand/new` через Laravel transport.
     * 5. Возвращает ответ как `DemandDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `payload`.
     * @return DemandDto
     */
    public function getDemandTemplate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DemandDto
    {
        $response = $this->operation(
            'getDemandTemplate',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DemandDto::class, $response);
    }

    /**
     * Изменить Отгрузку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/demand/{id}` через Laravel transport.
     * 5. Возвращает ответ как `DemandDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Demand`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return DemandDto
     */
    public function updateDemand(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\DemandDto
    {
        $response = $this->operation(
            'updateDemand',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DemandDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/demand/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateDemandMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateDemandMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/demand/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateDemandMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateDemandMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Изменить позицию Отгрузки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/demand/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/demand/{id}/positions/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `DemandPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `DemandPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return DemandPositionDto
     */
    public function updateDemandPosition(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\DemandPositionDto
    {
        $response = $this->operation(
            'updateDemandPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DemandPositionDto::class, $response);
    }

}
