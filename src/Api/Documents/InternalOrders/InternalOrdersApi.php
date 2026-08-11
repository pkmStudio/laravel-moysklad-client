<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InternalOrders;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\Contracts\InternalOrdersApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs\InternalOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs\InternalOrderListDto;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs\InternalOrderPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs\InternalOrderPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class InternalOrdersApi extends AbstractDocumentsApi implements InternalOrdersApiInterface
{

    /**
     * Создает внутренний заказ через `createInternalOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InternalOrderDto`.
     */
    public function createInternalOrder(
        InternalOrderDto $internalOrder,
        ?string $expand = null
    ): InternalOrderDto {
        return $this->postDto(EntityType::InternalOrder->endpoint(), $internalOrder, compact('expand'), InternalOrderDto::class);
    }
    /**
     * Создает внутренний заказ пачкой через `createInternalOrderBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<InternalOrderDto>
     */
    public function createInternalOrderBatch(
        MoySkladDtoCollection $internalOrders,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InternalOrder->endpoint().'/batch', $internalOrders, compact('expand'), InternalOrderDto::class);
    }
    /**
     * Создает дополнительное поле metadata для внутренний заказ через `createInternalOrderMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createInternalOrderMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::InternalOrder->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает статус metadata для внутренний заказ через `createInternalOrderMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createInternalOrderMetadataState(
        StateDto $state
    ): StateDto {
        return $this->postDto(EntityType::InternalOrder->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
    /**
     * Создает статусы metadata для внутренний заказ пачкой через `createInternalOrderMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createInternalOrderMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InternalOrder->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
    /**
     * Создает строки документа для внутренний заказ через `createInternalOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InternalOrderPositionDto`.
     */
    public function createInternalOrderPosition(
        string $id,
        InternalOrderPositionDto $internalOrderPosition,
        ?string $expand = null
    ): InternalOrderPositionDto {
        return $this->postDto(EntityType::InternalOrder->endpoint()."/${id}".'/positions', $internalOrderPosition, compact('expand'), InternalOrderPositionDto::class);
    }
    /**
     * Создает строки документа для внутренний заказ через `createInternalOrderPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<InternalOrderPositionDto>
     */
    public function createInternalOrderPositions(
        string $id,
        MoySkladDtoCollection $internalOrderPositions,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InternalOrder->endpoint()."/${id}".'/positions'.'/batch', $internalOrderPositions, compact('expand'), InternalOrderPositionDto::class);
    }
    /**
     * Удаляет внутренний заказ через `deleteInternalOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInternalOrder(
        string $id
    ): void {
        $this->deleteVoid(EntityType::InternalOrder->endpoint()."/${id}", []);
    }
    /**
     * Удаляет внутренний заказ пачкой через `deleteInternalOrderBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteInternalOrderBatch(
        MoySkladDtoCollection $internalOrders
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InternalOrder->endpoint().'/delete', $internalOrders, [], DeleteResultDto::class);
    }
    /**
     * Удаляет дополнительное поле metadata для внутренний заказ через `deleteInternalOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInternalOrderMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::InternalOrder->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для внутренний заказ через `deleteInternalOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInternalOrderMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::InternalOrder->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Удаляет строки документа для внутренний заказ через `deleteInternalOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInternalOrderPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void {
        $this->deleteVoid(EntityType::InternalOrder->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'));
    }
    /**
     * Удаляет строки документа для внутренний заказ пачкой через `deleteInternalOrderPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteInternalOrderPositionsBatch(
        string $id,
        MoySkladDtoCollection $internalOrderPositions
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InternalOrder->endpoint()."/${id}".'/positions'.'/delete', $internalOrderPositions, [], DeleteResultDto::class);
    }
    /**
     * Получает внутренний заказ через `getInternalOrderById`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InternalOrderDto`.
     */
    public function getInternalOrderById(
        string $id,
        ?string $expand = null
    ): InternalOrderDto {
        return $this->getDto(EntityType::InternalOrder->endpoint()."/${id}", compact('expand'), InternalOrderDto::class);
    }
    /**
     * Получает внутренний заказ через `getInternalOrderList`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InternalOrderListDto`.
     */
    public function getInternalOrderList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): InternalOrderListDto {
        return $this->getDto(EntityType::InternalOrder->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), InternalOrderListDto::class);
    }
    /**
     * Получает внутренний заказ через `getInternalOrderMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getInternalOrderMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::InternalOrder->endpoint().'/metadata', [], MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для внутренний заказ через `getInternalOrderMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getInternalOrderMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::InternalOrder->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для внутренний заказ через `getInternalOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getInternalOrderMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::InternalOrder->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для внутренний заказ через `getInternalOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getInternalOrderMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::InternalOrder->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает внутренний заказ через `getInternalOrderPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InternalOrderPositionDto`.
     */
    public function getInternalOrderPositionById(
        string $id,
        string $positionId,
        ?string $expand = null
    ): InternalOrderPositionDto {
        return $this->getDto(EntityType::InternalOrder->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'), InternalOrderPositionDto::class);
    }
    /**
     * Получает строки документа для внутренний заказ через `getInternalOrderPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InternalOrderPositionListDto`.
     */
    public function getInternalOrderPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null
    ): InternalOrderPositionListDto {
        return $this->getDto(EntityType::InternalOrder->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand'), InternalOrderPositionListDto::class);
    }
    /**
     * Получает шаблон для внутренний заказ через `getInternalOrderTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InternalOrderDto`.
     */
    public function getInternalOrderTemplate(
        
    ): InternalOrderDto {
        return $this->putDto(EntityType::InternalOrder->endpoint().'/new', null, [], InternalOrderDto::class);
    }
    /**
     * Обновляет внутренний заказ через `updateInternalOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InternalOrderDto`.
     */
    public function updateInternalOrder(
        string $id,
        InternalOrderDto $internalOrder,
        ?string $expand = null
    ): InternalOrderDto {
        return $this->putDto(EntityType::InternalOrder->endpoint()."/${id}", $internalOrder, compact('expand'), InternalOrderDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для внутренний заказ через `updateInternalOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateInternalOrderMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::InternalOrder->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для внутренний заказ через `updateInternalOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateInternalOrderMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::InternalOrder->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
    /**
     * Обновляет строки документа для внутренний заказ через `updateInternalOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InternalOrderPositionDto`.
     */
    public function updateInternalOrderPosition(
        string $id,
        string $positionId,
        InternalOrderPositionDto $internalOrderPosition,
        ?string $expand = null
    ): InternalOrderPositionDto {
        return $this->putDto(EntityType::InternalOrder->endpoint()."/${id}".'/positions'."/${positionId}", $internalOrderPosition, compact('expand'), InternalOrderPositionDto::class);
    }
}
