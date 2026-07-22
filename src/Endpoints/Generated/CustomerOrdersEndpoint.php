<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `CustomerOrders` из Remap 1.2.
 */
final readonly class CustomerOrdersEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/customerorder` через Laravel transport.
     * 5. Возвращает ответ как `CustomerOrderDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CustomerOrder`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CustomerOrderDto
     */
    public function createCustomerOrder(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderDto
    {
        $response = $this->operation(
            'createCustomerOrder',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderDto::class, $response);
    }

    /**
     * Массовое создание и обновление CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/customerorder/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CustomerOrder`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createCustomerOrderBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createCustomerOrderBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать Доп. поле CustomerOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/customerorder/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createCustomerOrderMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createCustomerOrderMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать статус CustomerOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/metadata/states`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/customerorder/metadata/states` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function createCustomerOrderMetadataState(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'createCustomerOrderMetadataState',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Массовое создание и обновление статусов CustomerOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/metadata/states/batch`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/customerorder/metadata/states/batch` через Laravel transport.
     * 5. Возвращает ответ как `StateRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateRowResultDto
     */
    public function createCustomerOrderMetadataStatesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto
    {
        $response = $this->operation(
            'createCustomerOrderMetadataStatesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto::class, $response);
    }

    /**
     * Добавить Событие Заказа покупателя.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}/notes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/customerorder/{id}/notes` через Laravel transport.
     * 5. Возвращает ответ как `EventNoteDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `EventNote`.
     * @return EventNoteDto
     */
    public function createCustomerOrderNote(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\EventNoteDto
    {
        $response = $this->operation(
            'createCustomerOrderNote',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EventNoteDto::class, $response);
    }

    /**
     * Создать и обновить позицию Заказа покупателя.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}/positions`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/customerorder/{id}/positions` через Laravel transport.
     * 5. Возвращает ответ как `CustomerOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CustomerOrderPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CustomerOrderPositionDto
     */
    public function createCustomerOrderPosition(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderPositionDto
    {
        $response = $this->operation(
            'createCustomerOrderPosition',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderPositionDto::class, $response);
    }

    /**
     * Массовое создание и обновление позиций Заказа покупателя.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}/positions/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/customerorder/{id}/positions/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CustomerOrderPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createCustomerOrderPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createCustomerOrderPositions',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/customerorder/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCustomerOrder(string $id): array
    {
        $response = $this->operation(
            'deleteCustomerOrder',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/customerorder/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CustomerOrder`.
     * @return DeleteRowResultDto
     */
    public function deleteCustomerOrderBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteCustomerOrderBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить отдельное доп. поле CustomerOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/customerorder/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCustomerOrderMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteCustomerOrderMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус CustomerOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/customerorder/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCustomerOrderMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteCustomerOrderMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить Событие Заказа покупателя.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}/notes/{noteId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/customerorder/{id}/notes/{noteId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $noteId Path-параметр `noteId`.
     * @return array<string, mixed>
     */
    public function deleteCustomerOrderNote(string $id, string $noteId): array
    {
        $response = $this->operation(
            'deleteCustomerOrderNote',
            path: ['id' => $id, 'noteId' => $noteId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить позицию CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `DELETE entity/customerorder/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function deleteCustomerOrderPosition(string $id, string $positionId, ?string $expand = null): array
    {
        $response = $this->operation(
            'deleteCustomerOrderPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление позиций CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}/positions/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/customerorder/{id}/positions/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CustomerOrderPosition`.
     * @return DeleteRowResultDto
     */
    public function deleteCustomerOrderPositionsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteCustomerOrderPositionsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/customerorder/{id}` через Laravel transport.
     * 4. Возвращает ответ как `CustomerOrderDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return CustomerOrderDto
     */
    public function getCustomerOrderById(string $id, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderDto
    {
        $response = $this->operation(
            'getCustomerOrderById',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderDto::class, $response);
    }

    /**
     * Получить список CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `expand`, `fields`.
     * 3. Выполняет `GET entity/customerorder` через Laravel transport.
     * 4. Возвращает ответ как `CustomerOrderListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return CustomerOrderListDto
     */
    public function getCustomerOrderList(int $limit = 1000, int $offset = 0, ?string $search = null, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderListDto
    {
        $response = $this->operation(
            'getCustomerOrderList',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderListDto::class, $response);
    }

    /**
     * Метаданные CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/customerorder/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @return DocumentMetadataDto
     */
    public function getCustomerOrderMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getCustomerOrderMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля CustomerOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/customerorder/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getCustomerOrderMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getCustomerOrderMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле CustomerOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/customerorder/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getCustomerOrderMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getCustomerOrderMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Отдельный статус CustomerOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/customerorder/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getCustomerOrderMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getCustomerOrderMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Получить Событие Заказа покупателя по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}/notes/{noteId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/customerorder/{id}/notes/{noteId}` через Laravel transport.
     * 4. Возвращает ответ как `EventNoteDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $noteId Path-параметр `noteId`.
     * @return EventNoteDto
     */
    public function getCustomerOrderNoteById(string $id, string $noteId): \PkmStudio\MoySkladClient\DTOs\Generated\EventNoteDto
    {
        $response = $this->operation(
            'getCustomerOrderNoteById',
            path: ['id' => $id, 'noteId' => $noteId],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EventNoteDto::class, $response);
    }

    /**
     * Получить список Событий Заказа покупателя.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}/notes`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`.
     * 3. Выполняет `GET entity/customerorder/{id}/notes` через Laravel transport.
     * 4. Возвращает ответ как `EventNoteListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @return EventNoteListDto
     */
    public function getCustomerOrderNotes(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\EventNoteListDto
    {
        $response = $this->operation(
            'getCustomerOrderNotes',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EventNoteListDto::class, $response);
    }

    /**
     * Получить позицию CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/customerorder/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `CustomerOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return CustomerOrderPositionDto
     */
    public function getCustomerOrderPositionById(string $id, string $positionId, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderPositionDto
    {
        $response = $this->operation(
            'getCustomerOrderPositionById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderPositionDto::class, $response);
    }

    /**
     * Получить позиции CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}/positions`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`, `fields`.
     * 3. Выполняет `GET entity/customerorder/{id}/positions` через Laravel transport.
     * 4. Возвращает ответ как `CustomerOrderPositionListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return CustomerOrderPositionListDto
     */
    public function getCustomerOrderPositions(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderPositionListDto
    {
        $response = $this->operation(
            'getCustomerOrderPositions',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderPositionListDto::class, $response);
    }

    /**
     * Шаблон CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/new`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/customerorder/new` через Laravel transport.
     * 5. Возвращает ответ как `CustomerOrderDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `payload`.
     * @return CustomerOrderDto
     */
    public function getCustomerOrderTemplate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderDto
    {
        $response = $this->operation(
            'getCustomerOrderTemplate',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderDto::class, $response);
    }

    /**
     * Изменить CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/customerorder/{id}` через Laravel transport.
     * 5. Возвращает ответ как `CustomerOrderDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CustomerOrder`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return CustomerOrderDto
     */
    public function updateCustomerOrder(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderDto
    {
        $response = $this->operation(
            'updateCustomerOrder',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле CustomerOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/customerorder/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateCustomerOrderMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateCustomerOrderMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус CustomerOrder.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/customerorder/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateCustomerOrderMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateCustomerOrderMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Обновить Событие Заказа покупателя.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}/notes/{noteId}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/customerorder/{id}/notes/{noteId}` через Laravel transport.
     * 5. Возвращает ответ как `EventNoteDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $noteId Path-параметр `noteId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `EventNote`.
     * @return EventNoteDto
     */
    public function updateCustomerOrderNote(string $id, string $noteId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\EventNoteDto
    {
        $response = $this->operation(
            'updateCustomerOrderNote',
            path: ['id' => $id, 'noteId' => $noteId],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EventNoteDto::class, $response);
    }

    /**
     * Изменить позицию CustomerOrders.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customerorder/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/customerorder/{id}/positions/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `CustomerOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CustomerOrderPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return CustomerOrderPositionDto
     */
    public function updateCustomerOrderPosition(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderPositionDto
    {
        $response = $this->operation(
            'updateCustomerOrderPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomerOrderPositionDto::class, $response);
    }

}
