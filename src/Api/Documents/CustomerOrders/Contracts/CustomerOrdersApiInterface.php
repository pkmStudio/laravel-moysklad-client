<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\EventNoteDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\EventNoteListDto;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderListDto;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderPositionListDto;

interface CustomerOrdersApiInterface extends MoySkladApiInterface
{

    /**
     * Создает или выполняет заказ покупателя через `createCustomerOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CustomerOrderDto`.
     */
    public function createCustomerOrder(
        CustomerOrderDto $customerOrder,
        ?string $expand = null
    ): CustomerOrderDto;
    /**
     * Создает или выполняет заказ покупателя через `createCustomerOrderBatch`.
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
    ): MoySkladDtoCollection;
    /**
     * Создает или выполняет заказ покупателя через `createCustomerOrderMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createCustomerOrderMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает или выполняет заказ покупателя через `createCustomerOrderMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createCustomerOrderMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает или выполняет заказ покупателя через `createCustomerOrderMetadataStatesBatch`.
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
    ): MoySkladDtoCollection;
    /**
     * Создает или выполняет заказ покупателя через `createCustomerOrderNote`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/notes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EventNoteDto`.
     */
    public function createCustomerOrderNote(
        string $id,
        EventNoteDto $note
    ): EventNoteDto;
    /**
     * Создает или выполняет заказ покупателя через `createCustomerOrderPosition`.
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
    ): CustomerOrderPositionDto;
    /**
     * Создает или выполняет заказ покупателя через `createCustomerOrderPositions`.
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
    ): MoySkladDtoCollection;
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
    ): void;
    /**
     * Создает или выполняет заказ покупателя через `deleteCustomerOrderBatch`.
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
    ): MoySkladDtoCollection;
    /**
     * Удаляет заказ покупателя через `deleteCustomerOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCustomerOrderMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет заказ покупателя через `deleteCustomerOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCustomerOrderMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет заказ покупателя через `deleteCustomerOrderNote`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/{id}/notes/{noteId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCustomerOrderNote(
        string $id,
        string $noteId
    ): void;
    /**
     * Удаляет заказ покупателя через `deleteCustomerOrderPosition`.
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
    ): void;
    /**
     * Создает или выполняет заказ покупателя через `deleteCustomerOrderPositionsBatch`.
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
    ): MoySkladDtoCollection;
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
    ): CustomerOrderDto;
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
    ): CustomerOrderListDto;
    /**
     * Получает заказ покупателя через `getCustomerOrderMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getCustomerOrderMetadata(
        
    ): MetadataDto;
    /**
     * Получает заказ покупателя через `getCustomerOrderMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getCustomerOrderMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает заказ покупателя через `getCustomerOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getCustomerOrderMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает заказ покупателя через `getCustomerOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getCustomerOrderMetadataStateById(
        string $id
    ): StateDto;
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
    ): EventNoteDto;
    /**
     * Получает заказ покупателя через `getCustomerOrderNotes`.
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
    ): EventNoteListDto;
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
    ): CustomerOrderPositionDto;
    /**
     * Получает заказ покупателя через `getCustomerOrderPositions`.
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
    ): CustomerOrderPositionListDto;
    /**
     * Обновляет или формирует заказ покупателя через `getCustomerOrderTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CustomerOrderDto`.
     */
    public function getCustomerOrderTemplate(
        
    ): CustomerOrderDto;
    /**
     * Обновляет или формирует заказ покупателя через `updateCustomerOrder`.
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
    ): CustomerOrderDto;
    /**
     * Обновляет или формирует заказ покупателя через `updateCustomerOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateCustomerOrderMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет или формирует заказ покупателя через `updateCustomerOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/customerorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateCustomerOrderMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет или формирует заказ покупателя через `updateCustomerOrderNote`.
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
    ): EventNoteDto;
    /**
     * Обновляет или формирует заказ покупателя через `updateCustomerOrderPosition`.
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
    ): CustomerOrderPositionDto;
}
