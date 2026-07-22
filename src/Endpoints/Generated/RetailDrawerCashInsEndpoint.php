<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `RetailDrawerCashIns` из Remap 1.2.
 */
final readonly class RetailDrawerCashInsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Добавить файлы к внесению денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/{id}/files`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashin/{id}/files` через Laravel transport.
     * 5. Возвращает ответ как `FileDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `FileUpload`.
     * @return FileDto
     */
    public function addRetailDrawerCashInFiles(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\FileDto
    {
        $response = $this->operation(
            'addRetailDrawerCashInFiles',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FileDto::class, $response);
    }

    /**
     * Создать Внесение денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashin` через Laravel transport.
     * 5. Возвращает ответ как `RetailDrawerCashInDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDrawerCashIn`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailDrawerCashInDto
     */
    public function createRetailDrawerCashIn(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashInDto
    {
        $response = $this->operation(
            'createRetailDrawerCashIn',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashInDto::class, $response);
    }

    /**
     * Массовое создание и обновление Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashin/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDrawerCashIn`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createRetailDrawerCashInBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createRetailDrawerCashInBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать доп. поле Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashin/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createRetailDrawerCashInMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createRetailDrawerCashInMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать статус Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/metadata/states`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashin/metadata/states` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function createRetailDrawerCashInMetadataState(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'createRetailDrawerCashInMetadataState',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Массовое создание и обновление статусов Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/metadata/states/batch`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashin/metadata/states/batch` через Laravel transport.
     * 5. Возвращает ответ как `StateRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateRowResultDto
     */
    public function createRetailDrawerCashInMetadataStatesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto
    {
        $response = $this->operation(
            'createRetailDrawerCashInMetadataStatesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto::class, $response);
    }

    /**
     * Удалить Внесение денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retaildrawercashin/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailDrawerCashIn(string $id): array
    {
        $response = $this->operation(
            'deleteRetailDrawerCashIn',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashin/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDrawerCashIn`.
     * @return DeleteRowResultDto
     */
    public function deleteRetailDrawerCashInBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteRetailDrawerCashInBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить файл внесения денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/{id}/files/{fileId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retaildrawercashin/{id}/files/{fileId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $fileId Path-параметр `fileId`.
     * @return array<string, mixed>
     */
    public function deleteRetailDrawerCashInFile(string $id, string $fileId): array
    {
        $response = $this->operation(
            'deleteRetailDrawerCashInFile',
            path: ['id' => $id, 'fileId' => $fileId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельное доп. поле Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retaildrawercashin/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailDrawerCashInMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteRetailDrawerCashInMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retaildrawercashin/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailDrawerCashInMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteRetailDrawerCashInMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Получить Внесение денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/retaildrawercashin/{id}` через Laravel transport.
     * 4. Возвращает ответ как `RetailDrawerCashInDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailDrawerCashInDto
     */
    public function getRetailDrawerCashInById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashInDto
    {
        $response = $this->operation(
            'getRetailDrawerCashInById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashInDto::class, $response);
    }

    /**
     * Получить файлы внесения денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/{id}/files`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/retaildrawercashin/{id}/files` через Laravel transport.
     * 4. Возвращает ответ как `MetaListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return MetaListDto
     */
    public function getRetailDrawerCashInFiles(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto
    {
        $response = $this->operation(
            'getRetailDrawerCashInFiles',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto::class, $response);
    }

    /**
     * Получить список Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `expand`.
     * 3. Выполняет `GET entity/retaildrawercashin` через Laravel transport.
     * 4. Возвращает ответ как `RetailDrawerCashInListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailDrawerCashInListDto
     */
    public function getRetailDrawerCashInList(int $limit = 1000, int $offset = 0, ?string $search = null, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashInListDto
    {
        $response = $this->operation(
            'getRetailDrawerCashInList',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashInListDto::class, $response);
    }

    /**
     * Метаданные Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/metadata`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/retaildrawercashin/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @param string|null $expand Query-параметр `expand`.
     * @return DocumentMetadataDto
     */
    public function getRetailDrawerCashInMetadata(?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getRetailDrawerCashInMetadata',
            path: [],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/retaildrawercashin/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getRetailDrawerCashInMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getRetailDrawerCashInMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retaildrawercashin/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getRetailDrawerCashInMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getRetailDrawerCashInMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Отдельный статус Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retaildrawercashin/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getRetailDrawerCashInMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getRetailDrawerCashInMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Шаблон Внесения денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/new`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildrawercashin/new` через Laravel transport.
     * 5. Возвращает ответ как `RetailDrawerCashInDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `payload`.
     * @return RetailDrawerCashInDto
     */
    public function getRetailDrawerCashInTemplate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashInDto
    {
        $response = $this->operation(
            'getRetailDrawerCashInTemplate',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashInDto::class, $response);
    }

    /**
     * Изменить Внесение денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildrawercashin/{id}` через Laravel transport.
     * 5. Возвращает ответ как `RetailDrawerCashInDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDrawerCashIn`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailDrawerCashInDto
     */
    public function updateRetailDrawerCashIn(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashInDto
    {
        $response = $this->operation(
            'updateRetailDrawerCashIn',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashInDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildrawercashin/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateRetailDrawerCashInMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateRetailDrawerCashInMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус Внесений денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashin/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildrawercashin/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateRetailDrawerCashInMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateRetailDrawerCashInMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

}
