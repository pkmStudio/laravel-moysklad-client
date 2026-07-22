<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `RetailDrawerCashOuts` из Remap 1.2.
 */
final readonly class RetailDrawerCashOutsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Добавить файлы к выплате денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/{id}/files`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashout/{id}/files` через Laravel transport.
     * 5. Возвращает ответ как `FileDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `FileUpload`.
     * @return FileDto
     */
    public function addRetailDrawerCashOutFiles(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\FileDto
    {
        $response = $this->operation(
            'addRetailDrawerCashOutFiles',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FileDto::class, $response);
    }

    /**
     * Создать Выплату денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashout` через Laravel transport.
     * 5. Возвращает ответ как `RetailDrawerCashOutDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDrawerCashOut`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailDrawerCashOutDto
     */
    public function createRetailDrawerCashOut(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashOutDto
    {
        $response = $this->operation(
            'createRetailDrawerCashOut',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashOutDto::class, $response);
    }

    /**
     * Массовое создание и обновление Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashout/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDrawerCashOut`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createRetailDrawerCashOutBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createRetailDrawerCashOutBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать доп. поле Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashout/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createRetailDrawerCashOutMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createRetailDrawerCashOutMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать статус Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/metadata/states`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashout/metadata/states` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function createRetailDrawerCashOutMetadataState(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'createRetailDrawerCashOutMetadataState',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Массовое создание и обновление статусов Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/metadata/states/batch`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashout/metadata/states/batch` через Laravel transport.
     * 5. Возвращает ответ как `StateRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateRowResultDto
     */
    public function createRetailDrawerCashOutMetadataStatesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto
    {
        $response = $this->operation(
            'createRetailDrawerCashOutMetadataStatesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto::class, $response);
    }

    /**
     * Удалить Выплату денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retaildrawercashout/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailDrawerCashOut(string $id): array
    {
        $response = $this->operation(
            'deleteRetailDrawerCashOut',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retaildrawercashout/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDrawerCashOut`.
     * @return DeleteRowResultDto
     */
    public function deleteRetailDrawerCashOutBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteRetailDrawerCashOutBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить файл выплаты денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/{id}/files/{fileId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retaildrawercashout/{id}/files/{fileId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $fileId Path-параметр `fileId`.
     * @return array<string, mixed>
     */
    public function deleteRetailDrawerCashOutFile(string $id, string $fileId): array
    {
        $response = $this->operation(
            'deleteRetailDrawerCashOutFile',
            path: ['id' => $id, 'fileId' => $fileId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельное доп. поле Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retaildrawercashout/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailDrawerCashOutMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteRetailDrawerCashOutMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retaildrawercashout/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailDrawerCashOutMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteRetailDrawerCashOutMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Получить Выплату денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/retaildrawercashout/{id}` через Laravel transport.
     * 4. Возвращает ответ как `RetailDrawerCashOutDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailDrawerCashOutDto
     */
    public function getRetailDrawerCashOutById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashOutDto
    {
        $response = $this->operation(
            'getRetailDrawerCashOutById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashOutDto::class, $response);
    }

    /**
     * Получить файл выплаты денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/{id}/files/{fileId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retaildrawercashout/{id}/files/{fileId}` через Laravel transport.
     * 4. Возвращает ответ как `FileDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $fileId Path-параметр `fileId`.
     * @return FileDto
     */
    public function getRetailDrawerCashOutFile(string $id, string $fileId): \PkmStudio\MoySkladClient\DTOs\Generated\FileDto
    {
        $response = $this->operation(
            'getRetailDrawerCashOutFile',
            path: ['id' => $id, 'fileId' => $fileId],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FileDto::class, $response);
    }

    /**
     * Получить файлы выплаты денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/{id}/files`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/retaildrawercashout/{id}/files` через Laravel transport.
     * 4. Возвращает ответ как `MetaListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return MetaListDto
     */
    public function getRetailDrawerCashOutFiles(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto
    {
        $response = $this->operation(
            'getRetailDrawerCashOutFiles',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto::class, $response);
    }

    /**
     * Получить список Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `expand`.
     * 3. Выполняет `GET entity/retaildrawercashout` через Laravel transport.
     * 4. Возвращает ответ как `RetailDrawerCashOutListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailDrawerCashOutListDto
     */
    public function getRetailDrawerCashOutList(int $limit = 1000, int $offset = 0, ?string $search = null, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashOutListDto
    {
        $response = $this->operation(
            'getRetailDrawerCashOutList',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashOutListDto::class, $response);
    }

    /**
     * Метаданные Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/metadata`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/retaildrawercashout/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @param string|null $expand Query-параметр `expand`.
     * @return DocumentMetadataDto
     */
    public function getRetailDrawerCashOutMetadata(?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getRetailDrawerCashOutMetadata',
            path: [],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/retaildrawercashout/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getRetailDrawerCashOutMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getRetailDrawerCashOutMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retaildrawercashout/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getRetailDrawerCashOutMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getRetailDrawerCashOutMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Отдельный статус Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retaildrawercashout/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getRetailDrawerCashOutMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getRetailDrawerCashOutMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Шаблон Выплаты денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/new`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildrawercashout/new` через Laravel transport.
     * 5. Возвращает ответ как `RetailDrawerCashOutDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `payload`.
     * @return RetailDrawerCashOutDto
     */
    public function getRetailDrawerCashOutTemplate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashOutDto
    {
        $response = $this->operation(
            'getRetailDrawerCashOutTemplate',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashOutDto::class, $response);
    }

    /**
     * Изменить Выплату денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildrawercashout/{id}` через Laravel transport.
     * 5. Возвращает ответ как `RetailDrawerCashOutDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailDrawerCashOut`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailDrawerCashOutDto
     */
    public function updateRetailDrawerCashOut(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashOutDto
    {
        $response = $this->operation(
            'updateRetailDrawerCashOut',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailDrawerCashOutDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildrawercashout/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateRetailDrawerCashOutMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateRetailDrawerCashOutMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус Выплат денег.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retaildrawercashout/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retaildrawercashout/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateRetailDrawerCashOutMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateRetailDrawerCashOutMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

}
