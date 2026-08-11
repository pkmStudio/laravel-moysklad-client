<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CustomerOrders;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\EventNoteDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\EventNoteListDto;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\Contracts\CustomerOrdersApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderListDto;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class CustomerOrdersApi extends AbstractDocumentsApi implements CustomerOrdersApiInterface
{

    /**
     * Создает заказ покупателя через `createCustomerOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CustomerOrderDto`.
     */
    public function createCustomerOrder(
        CustomerOrderDto $customerOrder,
        ?string $expand = null
    ): CustomerOrderDto {
        return $this->postDto(EntityType::CustomerOrder->endpoint(), $customerOrder, compact('expand'), CustomerOrderDto::class);
    }
    /**
     * Создает заказ покупателя пачкой через `createCustomerOrderBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<CustomerOrderDto>
     */
    public function createCustomerOrderBatch(
        MoySkladDtoCollection $customerOrders,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CustomerOrder->endpoint().'/batch', $customerOrders, compact('expand'), CustomerOrderDto::class);
    }
    /**
     * Создает дополнительное поле metadata для заказ покупателя через `createCustomerOrderMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createCustomerOrderMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::CustomerOrder->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает статус metadata для заказ покупателя через `createCustomerOrderMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createCustomerOrderMetadataState(
        StateDto $state
    ): StateDto {
        return $this->postDto(EntityType::CustomerOrder->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
    /**
     * Создает статусы metadata для заказ покупателя пачкой через `createCustomerOrderMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createCustomerOrderMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CustomerOrder->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
    /**
     * Создает строки документа для заказ покупателя через `createCustomerOrderNote`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/notes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EventNoteDto`.
     */
    public function createCustomerOrderNote(
        string $id,
        EventNoteDto $note
    ): EventNoteDto {
        return $this->postDto(EntityType::CustomerOrder->endpoint()."/${id}".'/notes', $note, [], EventNoteDto::class);
    }
    /**
     * Создает строки документа для заказ покупателя через `createCustomerOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CustomerOrderPositionDto`.
     */
    public function createCustomerOrderPosition(
        string $id,
        CustomerOrderPositionDto $customerOrderPosition,
        ?string $expand = null
    ): CustomerOrderPositionDto {
        return $this->postDto(EntityType::CustomerOrder->endpoint()."/${id}".'/positions', $customerOrderPosition, compact('expand'), CustomerOrderPositionDto::class);
    }
    /**
     * Создает строки документа для заказ покупателя через `createCustomerOrderPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<CustomerOrderPositionDto>
     */
    public function createCustomerOrderPositions(
        string $id,
        MoySkladDtoCollection $customerOrderPositions,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CustomerOrder->endpoint()."/${id}".'/positions'.'/batch', $customerOrderPositions, compact('expand'), CustomerOrderPositionDto::class);
    }
    /**
     * Удаляет заказ покупателя через `deleteCustomerOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCustomerOrder(
        string $id
    ): void {
        $this->deleteVoid(EntityType::CustomerOrder->endpoint()."/${id}", []);
    }
    /**
     * Удаляет заказ покупателя пачкой через `deleteCustomerOrderBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteCustomerOrderBatch(
        MoySkladDtoCollection $customerOrders
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CustomerOrder->endpoint().'/delete', $customerOrders, [], DeleteResultDto::class);
    }
    /**
     * Удаляет дополнительное поле metadata для заказ покупателя через `deleteCustomerOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCustomerOrderMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::CustomerOrder->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для заказ покупателя через `deleteCustomerOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCustomerOrderMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::CustomerOrder->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Удаляет строки документа для заказ покупателя через `deleteCustomerOrderNote`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/notes/{noteId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCustomerOrderNote(
        string $id,
        string $noteId
    ): void {
        $this->deleteVoid(EntityType::CustomerOrder->endpoint()."/${id}".'/notes'."/${noteId}", []);
    }
    /**
     * Удаляет строки документа для заказ покупателя через `deleteCustomerOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCustomerOrderPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void {
        $this->deleteVoid(EntityType::CustomerOrder->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'));
    }
    /**
     * Удаляет строки документа для заказ покупателя пачкой через `deleteCustomerOrderPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteCustomerOrderPositionsBatch(
        string $id,
        MoySkladDtoCollection $customerOrderPositions
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CustomerOrder->endpoint()."/${id}".'/positions'.'/delete', $customerOrderPositions, [], DeleteResultDto::class);
    }
    /**
     * Получает заказ покупателя через `getCustomerOrderById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CustomerOrderDto`.
     */
    public function getCustomerOrderById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): CustomerOrderDto {
        return $this->getDto(EntityType::CustomerOrder->endpoint()."/${id}", compact('expand', 'fields'), CustomerOrderDto::class);
    }
    /**
     * Получает заказ покупателя через `getCustomerOrderList`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CustomerOrderListDto`.
     */
    public function getCustomerOrderList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): CustomerOrderListDto {
        return $this->getDto(EntityType::CustomerOrder->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), CustomerOrderListDto::class);
    }
    /**
     * Получает заказ покупателя через `getCustomerOrderMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getCustomerOrderMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::CustomerOrder->endpoint().'/metadata', [], MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для заказ покупателя через `getCustomerOrderMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getCustomerOrderMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::CustomerOrder->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для заказ покупателя через `getCustomerOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getCustomerOrderMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::CustomerOrder->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для заказ покупателя через `getCustomerOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getCustomerOrderMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::CustomerOrder->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает заказ покупателя через `getCustomerOrderNoteById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/notes/{noteId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EventNoteDto`.
     */
    public function getCustomerOrderNoteById(
        string $id,
        string $noteId
    ): EventNoteDto {
        return $this->getDto(EntityType::CustomerOrder->endpoint()."/${id}".'/notes'."/${noteId}", [], EventNoteDto::class);
    }
    /**
     * Получает строки документа для заказ покупателя через `getCustomerOrderNotes`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/notes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EventNoteListDto`.
     */
    public function getCustomerOrderNotes(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null
    ): EventNoteListDto {
        return $this->getDto(EntityType::CustomerOrder->endpoint()."/${id}".'/notes', compact('limit', 'offset', 'expand'), EventNoteListDto::class);
    }
    /**
     * Получает заказ покупателя через `getCustomerOrderPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CustomerOrderPositionDto`.
     */
    public function getCustomerOrderPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): CustomerOrderPositionDto {
        return $this->getDto(EntityType::CustomerOrder->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand', 'fields'), CustomerOrderPositionDto::class);
    }
    /**
     * Получает строки документа для заказ покупателя через `getCustomerOrderPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CustomerOrderPositionListDto`.
     */
    public function getCustomerOrderPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): CustomerOrderPositionListDto {
        return $this->getDto(EntityType::CustomerOrder->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand', 'fields'), CustomerOrderPositionListDto::class);
    }
    /**
     * Получает шаблон для заказ покупателя через `getCustomerOrderTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CustomerOrderDto`.
     */
    public function getCustomerOrderTemplate(
        
    ): CustomerOrderDto {
        return $this->putDto(EntityType::CustomerOrder->endpoint().'/new', null, [], CustomerOrderDto::class);
    }
    /**
     * Обновляет заказ покупателя через `updateCustomerOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CustomerOrderDto`.
     */
    public function updateCustomerOrder(
        string $id,
        CustomerOrderDto $customerOrder,
        ?string $expand = null,
        ?string $fields = null
    ): CustomerOrderDto {
        return $this->putDto(EntityType::CustomerOrder->endpoint()."/${id}", $customerOrder, compact('expand', 'fields'), CustomerOrderDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для заказ покупателя через `updateCustomerOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateCustomerOrderMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::CustomerOrder->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для заказ покупателя через `updateCustomerOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateCustomerOrderMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::CustomerOrder->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
    /**
     * Обновляет строки документа для заказ покупателя через `updateCustomerOrderNote`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/notes/{noteId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EventNoteDto`.
     */
    public function updateCustomerOrderNote(
        string $id,
        string $noteId,
        EventNoteDto $note
    ): EventNoteDto {
        return $this->putDto(EntityType::CustomerOrder->endpoint()."/${id}".'/notes'."/${noteId}", $note, [], EventNoteDto::class);
    }
    /**
     * Обновляет строки документа для заказ покупателя через `updateCustomerOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CustomerOrderPositionDto`.
     */
    public function updateCustomerOrderPosition(
        string $id,
        string $positionId,
        CustomerOrderPositionDto $customerOrderPosition,
        ?string $expand = null,
        ?string $fields = null
    ): CustomerOrderPositionDto {
        return $this->putDto(EntityType::CustomerOrder->endpoint()."/${id}".'/positions'."/${positionId}", $customerOrderPosition, compact('expand', 'fields'), CustomerOrderPositionDto::class);
    }
}
