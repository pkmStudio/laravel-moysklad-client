<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `PurchaseOrders` из Remap 1.2.
 */
final readonly class PurchaseOrdersEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/purchaseorder` через Laravel transport.
     * 5. Возвращает ответ как `PurchaseOrderDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `PurchaseOrder`.
     * @param string|null $expand Query-параметр `expand`.
     * @return PurchaseOrderDto
     */
    public function createPurchaseOrder(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderDto
    {
        $response = $this->operation(
            'createPurchaseOrder',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderDto::class, $response);
    }

    /**
     * Массовое создание и обновление PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/purchaseorder/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `PurchaseOrder`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createPurchaseOrderBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createPurchaseOrderBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать Доп. поле PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/purchaseorder/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createPurchaseOrderMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createPurchaseOrderMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать статус PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/metadata/states`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/purchaseorder/metadata/states` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function createPurchaseOrderMetadataState(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'createPurchaseOrderMetadataState',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Массовое создание и обновление статусов PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/metadata/states/batch`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/purchaseorder/metadata/states/batch` через Laravel transport.
     * 5. Возвращает ответ как `StateRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateRowResultDto
     */
    public function createPurchaseOrderMetadataStatesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto
    {
        $response = $this->operation(
            'createPurchaseOrderMetadataStatesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto::class, $response);
    }

    /**
     * Добавить Событие Заказа поставщику.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}/notes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/purchaseorder/{id}/notes` через Laravel transport.
     * 5. Возвращает ответ как `EventNoteDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `EventNote`.
     * @return EventNoteDto
     */
    public function createPurchaseOrderNote(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\EventNoteDto
    {
        $response = $this->operation(
            'createPurchaseOrderNote',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EventNoteDto::class, $response);
    }

    /**
     * Создать и обновить позицию Заказа поставщику.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}/positions`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/purchaseorder/{id}/positions` через Laravel transport.
     * 5. Возвращает ответ как `PurchaseOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `PurchaseOrderPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return PurchaseOrderPositionDto
     */
    public function createPurchaseOrderPosition(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderPositionDto
    {
        $response = $this->operation(
            'createPurchaseOrderPosition',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderPositionDto::class, $response);
    }

    /**
     * Массовое создание и обновление позиций Заказа поставщику.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}/positions/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/purchaseorder/{id}/positions/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `PurchaseOrderPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createPurchaseOrderPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createPurchaseOrderPositions',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/purchaseorder/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deletePurchaseOrder(string $id): array
    {
        $response = $this->operation(
            'deletePurchaseOrder',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/purchaseorder/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `PurchaseOrder`.
     * @return DeleteRowResultDto
     */
    public function deletePurchaseOrderBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deletePurchaseOrderBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить отдельное доп. поле PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/purchaseorder/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deletePurchaseOrderMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deletePurchaseOrderMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/purchaseorder/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deletePurchaseOrderMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deletePurchaseOrderMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить Событие Заказа поставщику.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}/notes/{noteId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/purchaseorder/{id}/notes/{noteId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $noteId Path-параметр `noteId`.
     * @return array<string, mixed>
     */
    public function deletePurchaseOrderNote(string $id, string $noteId): array
    {
        $response = $this->operation(
            'deletePurchaseOrderNote',
            path: ['id' => $id, 'noteId' => $noteId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить позицию PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `DELETE entity/purchaseorder/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function deletePurchaseOrderPosition(string $id, string $positionId, ?string $expand = null): array
    {
        $response = $this->operation(
            'deletePurchaseOrderPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление позиций PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}/positions/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/purchaseorder/{id}/positions/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `PurchaseOrderPosition`.
     * @return DeleteRowResultDto
     */
    public function deletePurchaseOrderPositionsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deletePurchaseOrderPositionsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/purchaseorder/{id}` через Laravel transport.
     * 4. Возвращает ответ как `PurchaseOrderDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return PurchaseOrderDto
     */
    public function getPurchaseOrderById(string $id, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderDto
    {
        $response = $this->operation(
            'getPurchaseOrderById',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderDto::class, $response);
    }

    /**
     * Получить список PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `expand`, `fields`.
     * 3. Выполняет `GET entity/purchaseorder` через Laravel transport.
     * 4. Возвращает ответ как `PurchaseOrderListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return PurchaseOrderListDto
     */
    public function getPurchaseOrderList(int $limit = 1000, int $offset = 0, ?string $search = null, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderListDto
    {
        $response = $this->operation(
            'getPurchaseOrderList',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderListDto::class, $response);
    }

    /**
     * Метаданные PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/purchaseorder/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @return DocumentMetadataDto
     */
    public function getPurchaseOrderMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getPurchaseOrderMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/purchaseorder/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getPurchaseOrderMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getPurchaseOrderMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/purchaseorder/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getPurchaseOrderMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getPurchaseOrderMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Отдельный статус PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/purchaseorder/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getPurchaseOrderMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getPurchaseOrderMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Получить Событие Заказа поставщику по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}/notes/{noteId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/purchaseorder/{id}/notes/{noteId}` через Laravel transport.
     * 4. Возвращает ответ как `EventNoteDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $noteId Path-параметр `noteId`.
     * @return EventNoteDto
     */
    public function getPurchaseOrderNoteById(string $id, string $noteId): \PkmStudio\MoySkladClient\DTOs\Generated\EventNoteDto
    {
        $response = $this->operation(
            'getPurchaseOrderNoteById',
            path: ['id' => $id, 'noteId' => $noteId],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EventNoteDto::class, $response);
    }

    /**
     * Получить список Событий Заказа поставщику.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}/notes`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`.
     * 3. Выполняет `GET entity/purchaseorder/{id}/notes` через Laravel transport.
     * 4. Возвращает ответ как `EventNoteListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @return EventNoteListDto
     */
    public function getPurchaseOrderNotes(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\EventNoteListDto
    {
        $response = $this->operation(
            'getPurchaseOrderNotes',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EventNoteListDto::class, $response);
    }

    /**
     * Получить позицию PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/purchaseorder/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `PurchaseOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return PurchaseOrderPositionDto
     */
    public function getPurchaseOrderPositionById(string $id, string $positionId, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderPositionDto
    {
        $response = $this->operation(
            'getPurchaseOrderPositionById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderPositionDto::class, $response);
    }

    /**
     * Получить позиции PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}/positions`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`, `fields`.
     * 3. Выполняет `GET entity/purchaseorder/{id}/positions` через Laravel transport.
     * 4. Возвращает ответ как `PurchaseOrderPositionListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return PurchaseOrderPositionListDto
     */
    public function getPurchaseOrderPositions(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderPositionListDto
    {
        $response = $this->operation(
            'getPurchaseOrderPositions',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderPositionListDto::class, $response);
    }

    /**
     * Шаблон PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/new`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/purchaseorder/new` через Laravel transport.
     * 5. Возвращает ответ как `PurchaseOrderDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `payload`.
     * @return PurchaseOrderDto
     */
    public function getPurchaseOrderTemplate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderDto
    {
        $response = $this->operation(
            'getPurchaseOrderTemplate',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderDto::class, $response);
    }

    /**
     * Изменить PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/purchaseorder/{id}` через Laravel transport.
     * 5. Возвращает ответ как `PurchaseOrderDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `PurchaseOrder`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return PurchaseOrderDto
     */
    public function updatePurchaseOrder(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderDto
    {
        $response = $this->operation(
            'updatePurchaseOrder',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/purchaseorder/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updatePurchaseOrderMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updatePurchaseOrderMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/purchaseorder/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updatePurchaseOrderMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updatePurchaseOrderMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Обновить Событие Заказа поставщику.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}/notes/{noteId}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/purchaseorder/{id}/notes/{noteId}` через Laravel transport.
     * 5. Возвращает ответ как `EventNoteDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $noteId Path-параметр `noteId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `EventNote`.
     * @return EventNoteDto
     */
    public function updatePurchaseOrderNote(string $id, string $noteId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\EventNoteDto
    {
        $response = $this->operation(
            'updatePurchaseOrderNote',
            path: ['id' => $id, 'noteId' => $noteId],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EventNoteDto::class, $response);
    }

    /**
     * Изменить позицию PurchaseOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/purchaseorder/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/purchaseorder/{id}/positions/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `PurchaseOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `PurchaseOrderPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return PurchaseOrderPositionDto
     */
    public function updatePurchaseOrderPosition(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderPositionDto
    {
        $response = $this->operation(
            'updatePurchaseOrderPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PurchaseOrderPositionDto::class, $response);
    }

}
