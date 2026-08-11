<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\EventNoteDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\EventNoteListDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\DTOs\PurchaseOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\DTOs\PurchaseOrderListDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\DTOs\PurchaseOrderPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\DTOs\PurchaseOrderPositionListDto;

interface PurchaseOrdersApiInterface extends MoySkladApiInterface
{

    /**
     * Создает заказ поставщику через `createPurchaseOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseOrderDto`.
     */
    public function createPurchaseOrder(
        PurchaseOrderDto $purchaseOrder,
        ?string $expand = null
    ): PurchaseOrderDto;
    /**
     * Создает заказ поставщику пачкой через `createPurchaseOrderBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<PurchaseOrderDto>
     */
    public function createPurchaseOrderBatch(
        MoySkladDtoCollection $purchaseOrders,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает дополнительное поле metadata для заказ поставщику через `createPurchaseOrderMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createPurchaseOrderMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает статус metadata для заказ поставщику через `createPurchaseOrderMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createPurchaseOrderMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает статусы metadata для заказ поставщику пачкой через `createPurchaseOrderMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createPurchaseOrderMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection;
    /**
     * Создает строки документа для заказ поставщику через `createPurchaseOrderNote`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}/notes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EventNoteDto`.
     */
    public function createPurchaseOrderNote(
        string $id,
        EventNoteDto $note
    ): EventNoteDto;
    /**
     * Создает строки документа для заказ поставщику через `createPurchaseOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseOrderPositionDto`.
     */
    public function createPurchaseOrderPosition(
        string $id,
        PurchaseOrderPositionDto $purchaseOrderPosition,
        ?string $expand = null
    ): PurchaseOrderPositionDto;
    /**
     * Создает строки документа для заказ поставщику через `createPurchaseOrderPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<PurchaseOrderPositionDto>
     */
    public function createPurchaseOrderPositions(
        string $id,
        MoySkladDtoCollection $purchaseOrderPositions,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Удаляет заказ поставщику через `deletePurchaseOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePurchaseOrder(
        string $id
    ): void;
    /**
     * Удаляет заказ поставщику пачкой через `deletePurchaseOrderBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deletePurchaseOrderBatch(
        MoySkladDtoCollection $purchaseOrders
    ): MoySkladDtoCollection;
    /**
     * Удаляет дополнительное поле metadata для заказ поставщику через `deletePurchaseOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePurchaseOrderMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет статус metadata для заказ поставщику через `deletePurchaseOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePurchaseOrderMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет строки документа для заказ поставщику через `deletePurchaseOrderNote`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}/notes/{noteId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePurchaseOrderNote(
        string $id,
        string $noteId
    ): void;
    /**
     * Удаляет строки документа для заказ поставщику через `deletePurchaseOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePurchaseOrderPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void;
    /**
     * Удаляет строки документа для заказ поставщику пачкой через `deletePurchaseOrderPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deletePurchaseOrderPositionsBatch(
        string $id,
        MoySkladDtoCollection $purchaseOrderPositions
    ): MoySkladDtoCollection;
    /**
     * Получает заказ поставщику через `getPurchaseOrderById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseOrderDto`.
     */
    public function getPurchaseOrderById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): PurchaseOrderDto;
    /**
     * Получает заказ поставщику через `getPurchaseOrderList`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseOrderListDto`.
     */
    public function getPurchaseOrderList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): PurchaseOrderListDto;
    /**
     * Получает заказ поставщику через `getPurchaseOrderMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getPurchaseOrderMetadata(
        
    ): MetadataDto;
    /**
     * Получает дополнительное поле metadata для заказ поставщику через `getPurchaseOrderMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getPurchaseOrderMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает дополнительное поле metadata для заказ поставщику через `getPurchaseOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getPurchaseOrderMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает статус metadata для заказ поставщику через `getPurchaseOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getPurchaseOrderMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает заказ поставщику через `getPurchaseOrderNoteById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}/notes/{noteId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EventNoteDto`.
     */
    public function getPurchaseOrderNoteById(
        string $id,
        string $noteId
    ): EventNoteDto;
    /**
     * Получает строки документа для заказ поставщику через `getPurchaseOrderNotes`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}/notes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EventNoteListDto`.
     */
    public function getPurchaseOrderNotes(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null
    ): EventNoteListDto;
    /**
     * Получает заказ поставщику через `getPurchaseOrderPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseOrderPositionDto`.
     */
    public function getPurchaseOrderPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): PurchaseOrderPositionDto;
    /**
     * Получает строки документа для заказ поставщику через `getPurchaseOrderPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseOrderPositionListDto`.
     */
    public function getPurchaseOrderPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): PurchaseOrderPositionListDto;
    /**
     * Получает шаблон для заказ поставщику через `getPurchaseOrderTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseOrderDto`.
     */
    public function getPurchaseOrderTemplate(
        
    ): PurchaseOrderDto;
    /**
     * Обновляет заказ поставщику через `updatePurchaseOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseOrderDto`.
     */
    public function updatePurchaseOrder(
        string $id,
        PurchaseOrderDto $purchaseOrder,
        ?string $expand = null,
        ?string $fields = null
    ): PurchaseOrderDto;
    /**
     * Обновляет дополнительное поле metadata для заказ поставщику через `updatePurchaseOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updatePurchaseOrderMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет статус metadata для заказ поставщику через `updatePurchaseOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updatePurchaseOrderMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет строки документа для заказ поставщику через `updatePurchaseOrderNote`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}/notes/{noteId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EventNoteDto`.
     */
    public function updatePurchaseOrderNote(
        string $id,
        string $noteId,
        EventNoteDto $note
    ): EventNoteDto;
    /**
     * Обновляет строки документа для заказ поставщику через `updatePurchaseOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseOrderPositionDto`.
     */
    public function updatePurchaseOrderPosition(
        string $id,
        string $positionId,
        PurchaseOrderPositionDto $purchaseOrderPosition,
        ?string $expand = null,
        ?string $fields = null
    ): PurchaseOrderPositionDto;
}
