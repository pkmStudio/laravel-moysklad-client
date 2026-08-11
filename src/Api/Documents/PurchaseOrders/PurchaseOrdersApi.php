<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\EventNoteDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\EventNoteListDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\Contracts\PurchaseOrdersApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\DTOs\PurchaseOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\DTOs\PurchaseOrderListDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\DTOs\PurchaseOrderPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\DTOs\PurchaseOrderPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class PurchaseOrdersApi extends AbstractDocumentsApi implements PurchaseOrdersApiInterface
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
    ): PurchaseOrderDto {
        return $this->postDto(EntityType::PurchaseOrder->endpoint(), $purchaseOrder, compact('expand'), PurchaseOrderDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PurchaseOrder->endpoint().'/batch', $purchaseOrders, compact('expand'), PurchaseOrderDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::PurchaseOrder->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->postDto(EntityType::PurchaseOrder->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PurchaseOrder->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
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
    ): EventNoteDto {
        return $this->postDto(EntityType::PurchaseOrder->endpoint()."/${id}".'/notes', $note, [], EventNoteDto::class);
    }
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
    ): PurchaseOrderPositionDto {
        return $this->postDto(EntityType::PurchaseOrder->endpoint()."/${id}".'/positions', $purchaseOrderPosition, compact('expand'), PurchaseOrderPositionDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PurchaseOrder->endpoint()."/${id}".'/positions'.'/batch', $purchaseOrderPositions, compact('expand'), PurchaseOrderPositionDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PurchaseOrder->endpoint()."/${id}", []);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PurchaseOrder->endpoint().'/delete', $purchaseOrders, [], DeleteResultDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PurchaseOrder->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PurchaseOrder->endpoint().'/metadata'.'/states'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PurchaseOrder->endpoint()."/${id}".'/notes'."/${noteId}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PurchaseOrder->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'));
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PurchaseOrder->endpoint()."/${id}".'/positions'.'/delete', $purchaseOrderPositions, [], DeleteResultDto::class);
    }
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
    ): PurchaseOrderDto {
        return $this->getDto(EntityType::PurchaseOrder->endpoint()."/${id}", compact('expand', 'fields'), PurchaseOrderDto::class);
    }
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
    ): PurchaseOrderListDto {
        return $this->getDto(EntityType::PurchaseOrder->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), PurchaseOrderListDto::class);
    }
    /**
     * Получает заказ поставщику через `getPurchaseOrderMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getPurchaseOrderMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::PurchaseOrder->endpoint().'/metadata', [], MetadataDto::class);
    }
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
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::PurchaseOrder->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::PurchaseOrder->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->getDto(EntityType::PurchaseOrder->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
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
    ): EventNoteDto {
        return $this->getDto(EntityType::PurchaseOrder->endpoint()."/${id}".'/notes'."/${noteId}", [], EventNoteDto::class);
    }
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
    ): EventNoteListDto {
        return $this->getDto(EntityType::PurchaseOrder->endpoint()."/${id}".'/notes', compact('limit', 'offset', 'expand'), EventNoteListDto::class);
    }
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
    ): PurchaseOrderPositionDto {
        return $this->getDto(EntityType::PurchaseOrder->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand', 'fields'), PurchaseOrderPositionDto::class);
    }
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
    ): PurchaseOrderPositionListDto {
        return $this->getDto(EntityType::PurchaseOrder->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand', 'fields'), PurchaseOrderPositionListDto::class);
    }
    /**
     * Получает шаблон для заказ поставщику через `getPurchaseOrderTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchaseorder/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseOrderDto`.
     */
    public function getPurchaseOrderTemplate(
        
    ): PurchaseOrderDto {
        return $this->putDto(EntityType::PurchaseOrder->endpoint().'/new', null, [], PurchaseOrderDto::class);
    }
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
    ): PurchaseOrderDto {
        return $this->putDto(EntityType::PurchaseOrder->endpoint()."/${id}", $purchaseOrder, compact('expand', 'fields'), PurchaseOrderDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::PurchaseOrder->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->putDto(EntityType::PurchaseOrder->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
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
    ): EventNoteDto {
        return $this->putDto(EntityType::PurchaseOrder->endpoint()."/${id}".'/notes'."/${noteId}", $note, [], EventNoteDto::class);
    }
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
    ): PurchaseOrderPositionDto {
        return $this->putDto(EntityType::PurchaseOrder->endpoint()."/${id}".'/positions'."/${positionId}", $purchaseOrderPosition, compact('expand', 'fields'), PurchaseOrderPositionDto::class);
    }
}
