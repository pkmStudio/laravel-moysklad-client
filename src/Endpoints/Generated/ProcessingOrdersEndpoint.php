<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `ProcessingOrders` из Remap 1.2.
 */
final readonly class ProcessingOrdersEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Добавить файлы к Заказу на производство.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}/files`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingorder/{id}/files` через Laravel transport.
     * 5. Возвращает ответ как `FileDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `FileUpload`.
     * @return FileDto
     */
    public function addProcessingOrderFiles(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\FileDto
    {
        $response = $this->operation(
            'addProcessingOrderFiles',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FileDto::class, $response);
    }

    /**
     * Создать ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingorder` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingOrderDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingOrder`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingOrderDto
     */
    public function createProcessingOrder(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderDto
    {
        $response = $this->operation(
            'createProcessingOrder',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderDto::class, $response);
    }

    /**
     * Массовое создание и обновление ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingorder/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingOrder`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createProcessingOrderBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createProcessingOrderBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать Доп. поле ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingorder/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createProcessingOrderMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createProcessingOrderMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать статус ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/metadata/states`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingorder/metadata/states` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function createProcessingOrderMetadataState(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'createProcessingOrderMetadataState',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Массовое создание и обновление статусов ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/metadata/states/batch`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingorder/metadata/states/batch` через Laravel transport.
     * 5. Возвращает ответ как `StateRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateRowResultDto
     */
    public function createProcessingOrderMetadataStatesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto
    {
        $response = $this->operation(
            'createProcessingOrderMetadataStatesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto::class, $response);
    }

    /**
     * Обновить позицию ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}/positions`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingorder/{id}/positions` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingOrderPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingOrderPositionDto
     */
    public function createProcessingOrderPosition(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderPositionDto
    {
        $response = $this->operation(
            'createProcessingOrderPosition',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderPositionDto::class, $response);
    }

    /**
     * Массовое изменение позиций Заказа на производство.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}/positions/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingorder/{id}/positions/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingOrderPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createProcessingOrderPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createProcessingOrderPositions',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingorder/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteProcessingOrder(string $id): array
    {
        $response = $this->operation(
            'deleteProcessingOrder',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingorder/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingOrder`.
     * @return DeleteRowResultDto
     */
    public function deleteProcessingOrderBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteProcessingOrderBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить файл Заказа на производство.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}/files/{fileId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingorder/{id}/files/{fileId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $fileId Path-параметр `fileId`.
     * @return array<string, mixed>
     */
    public function deleteProcessingOrderFile(string $id, string $fileId): array
    {
        $response = $this->operation(
            'deleteProcessingOrderFile',
            path: ['id' => $id, 'fileId' => $fileId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельное доп. поле ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingorder/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteProcessingOrderMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteProcessingOrderMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingorder/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteProcessingOrderMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteProcessingOrderMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить позицию ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}/positions/{positionId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingorder/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @return array<string, mixed>
     */
    public function deleteProcessingOrderPosition(string $id, string $positionId): array
    {
        $response = $this->operation(
            'deleteProcessingOrderPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление позиций ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}/positions/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingorder/{id}/positions/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingOrderPosition`.
     * @return DeleteRowResultDto
     */
    public function deleteProcessingOrderPositionsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteProcessingOrderPositionsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/processingorder/{id}` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingOrderDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingOrderDto
     */
    public function getProcessingOrderById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderDto
    {
        $response = $this->operation(
            'getProcessingOrderById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderDto::class, $response);
    }

    /**
     * Получить файл Заказа на производство.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}/files/{fileId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/processingorder/{id}/files/{fileId}` через Laravel transport.
     * 4. Возвращает ответ как `FileDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $fileId Path-параметр `fileId`.
     * @return FileDto
     */
    public function getProcessingOrderFile(string $id, string $fileId): \PkmStudio\MoySkladClient\DTOs\Generated\FileDto
    {
        $response = $this->operation(
            'getProcessingOrderFile',
            path: ['id' => $id, 'fileId' => $fileId],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FileDto::class, $response);
    }

    /**
     * Получить файлы Заказа на производство.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}/files`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/processingorder/{id}/files` через Laravel transport.
     * 4. Возвращает ответ как `MetaListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return MetaListDto
     */
    public function getProcessingOrderFiles(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto
    {
        $response = $this->operation(
            'getProcessingOrderFiles',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto::class, $response);
    }

    /**
     * Получить список ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `expand`.
     * 3. Выполняет `GET entity/processingorder` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingOrderListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingOrderListDto
     */
    public function getProcessingOrderList(int $limit = 1000, int $offset = 0, ?string $search = null, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderListDto
    {
        $response = $this->operation(
            'getProcessingOrderList',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderListDto::class, $response);
    }

    /**
     * Метаданные ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/processingorder/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @return DocumentMetadataDto
     */
    public function getProcessingOrderMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getProcessingOrderMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/processingorder/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getProcessingOrderMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getProcessingOrderMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/processingorder/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getProcessingOrderMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getProcessingOrderMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Отдельный статус ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/processingorder/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getProcessingOrderMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getProcessingOrderMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Получить позицию ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/processingorder/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingOrderPositionDto
     */
    public function getProcessingOrderPositionById(string $id, string $positionId, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderPositionDto
    {
        $response = $this->operation(
            'getProcessingOrderPositionById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderPositionDto::class, $response);
    }

    /**
     * Получить позиции ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}/positions`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`.
     * 3. Выполняет `GET entity/processingorder/{id}/positions` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingOrderPositionDto
     */
    public function getProcessingOrderPositions(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderPositionDto
    {
        $response = $this->operation(
            'getProcessingOrderPositions',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderPositionDto::class, $response);
    }

    /**
     * Шаблон ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/new`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingorder/new` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingOrderDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `payload`.
     * @return ProcessingOrderDto
     */
    public function getProcessingOrderTemplate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderDto
    {
        $response = $this->operation(
            'getProcessingOrderTemplate',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderDto::class, $response);
    }

    /**
     * Изменить ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingorder/{id}` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingOrderDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingOrder`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingOrderDto
     */
    public function updateProcessingOrder(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderDto
    {
        $response = $this->operation(
            'updateProcessingOrder',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingorder/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateProcessingOrderMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateProcessingOrderMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingorder/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateProcessingOrderMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateProcessingOrderMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Изменить позицию ProcessingOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingorder/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingorder/{id}/positions/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingOrderPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingOrderPositionDto
     */
    public function updateProcessingOrderPosition(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderPositionDto
    {
        $response = $this->operation(
            'updateProcessingOrderPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingOrderPositionDto::class, $response);
    }

}
