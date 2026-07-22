<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Supplies` из Remap 1.2.
 */
final readonly class SuppliesEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Добавить файлы к Приемке.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}/files`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/supply/{id}/files` через Laravel transport.
     * 5. Возвращает ответ как `FileDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `FileUpload`.
     * @return FileDto
     */
    public function addSupplyFiles(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\FileDto
    {
        $response = $this->operation(
            'addSupplyFiles',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FileDto::class, $response);
    }

    /**
     * Создать Приемку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/supply` через Laravel transport.
     * 5. Возвращает ответ как `SupplyDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Supply`.
     * @param string|null $expand Query-параметр `expand`.
     * @return SupplyDto
     */
    public function createSupply(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\SupplyDto
    {
        $response = $this->operation(
            'createSupply',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SupplyDto::class, $response);
    }

    /**
     * Массовое создание и обновление Приемок.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/supply/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Supply`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createSupplyBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createSupplyBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать доп. поле Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/supply/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createSupplyMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createSupplyMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать статус Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/metadata/states`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/supply/metadata/states` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function createSupplyMetadataState(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'createSupplyMetadataState',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Массовое создание и обновление статусов Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/metadata/states/batch`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/supply/metadata/states/batch` через Laravel transport.
     * 5. Возвращает ответ как `StateRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateRowResultDto
     */
    public function createSupplyMetadataStatesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto
    {
        $response = $this->operation(
            'createSupplyMetadataStatesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto::class, $response);
    }

    /**
     * Создать и обновить позицию Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}/positions`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/supply/{id}/positions` через Laravel transport.
     * 5. Возвращает ответ как `SupplyPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `SupplyPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return SupplyPositionDto
     */
    public function createSupplyPosition(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\SupplyPositionDto
    {
        $response = $this->operation(
            'createSupplyPosition',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SupplyPositionDto::class, $response);
    }

    /**
     * Массовое создание и обновление позиций Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}/positions/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/supply/{id}/positions/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `SupplyPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createSupplyPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createSupplyPositions',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить Приемку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/supply/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteSupply(string $id): array
    {
        $response = $this->operation(
            'deleteSupply',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление Приемок.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/supply/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Supply`.
     * @return DeleteRowResultDto
     */
    public function deleteSupplyBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteSupplyBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить файл Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}/files/{fileId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/supply/{id}/files/{fileId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $fileId Path-параметр `fileId`.
     * @return array<string, mixed>
     */
    public function deleteSupplyFile(string $id, string $fileId): array
    {
        $response = $this->operation(
            'deleteSupplyFile',
            path: ['id' => $id, 'fileId' => $fileId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельное доп. поле Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/supply/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteSupplyMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteSupplyMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/supply/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteSupplyMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteSupplyMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить позицию Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `DELETE entity/supply/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function deleteSupplyPosition(string $id, string $positionId, ?string $expand = null): array
    {
        $response = $this->operation(
            'deleteSupplyPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление позиций Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}/positions/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/supply/{id}/positions/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `SupplyPosition`.
     * @return DeleteRowResultDto
     */
    public function deleteSupplyPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteSupplyPositions',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить Приемку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/supply/{id}` через Laravel transport.
     * 4. Возвращает ответ как `SupplyDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return SupplyDto
     */
    public function getSupplyById(string $id, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\SupplyDto
    {
        $response = $this->operation(
            'getSupplyById',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SupplyDto::class, $response);
    }

    /**
     * Получить файлы Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}/files`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/supply/{id}/files` через Laravel transport.
     * 4. Возвращает ответ как `MetaListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return MetaListDto
     */
    public function getSupplyFiles(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto
    {
        $response = $this->operation(
            'getSupplyFiles',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto::class, $response);
    }

    /**
     * Получить список Приемок.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `expand`, `fields`.
     * 3. Выполняет `GET entity/supply` через Laravel transport.
     * 4. Возвращает ответ как `SupplyListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return SupplyListDto
     */
    public function getSupplyList(int $limit = 1000, int $offset = 0, ?string $search = null, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\SupplyListDto
    {
        $response = $this->operation(
            'getSupplyList',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SupplyListDto::class, $response);
    }

    /**
     * Метаданные Приемок.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/metadata`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/supply/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @param string|null $expand Query-параметр `expand`.
     * @return DocumentMetadataDto
     */
    public function getSupplyMetadata(?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getSupplyMetadata',
            path: [],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/supply/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getSupplyMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getSupplyMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/supply/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getSupplyMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getSupplyMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Отдельный статус Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/supply/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getSupplyMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getSupplyMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Получить позицию Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/supply/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `SupplyPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return SupplyPositionDto
     */
    public function getSupplyPositionById(string $id, string $positionId, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\SupplyPositionDto
    {
        $response = $this->operation(
            'getSupplyPositionById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SupplyPositionDto::class, $response);
    }

    /**
     * Получить позиции Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}/positions`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`, `fields`.
     * 3. Выполняет `GET entity/supply/{id}/positions` через Laravel transport.
     * 4. Возвращает ответ как `SupplyPositionListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return SupplyPositionListDto
     */
    public function getSupplyPositions(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\SupplyPositionListDto
    {
        $response = $this->operation(
            'getSupplyPositions',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SupplyPositionListDto::class, $response);
    }

    /**
     * Шаблон Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/new`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/supply/new` через Laravel transport.
     * 5. Возвращает ответ как `SupplyDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `payload`.
     * @return SupplyDto
     */
    public function getSupplyTemplate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\SupplyDto
    {
        $response = $this->operation(
            'getSupplyTemplate',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SupplyDto::class, $response);
    }

    /**
     * Изменить Приемку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/supply/{id}` через Laravel transport.
     * 5. Возвращает ответ как `SupplyDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Supply`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return SupplyDto
     */
    public function updateSupply(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\SupplyDto
    {
        $response = $this->operation(
            'updateSupply',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SupplyDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/supply/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateSupplyMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateSupplyMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/supply/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateSupplyMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateSupplyMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Изменить позицию Приемки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/supply/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/supply/{id}/positions/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `SupplyPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `SupplyPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return SupplyPositionDto
     */
    public function updateSupplyPosition(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\SupplyPositionDto
    {
        $response = $this->operation(
            'updateSupplyPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SupplyPositionDto::class, $response);
    }

}
