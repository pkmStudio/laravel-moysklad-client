<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InternalOrders\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs\InternalOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs\InternalOrderListDto;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs\InternalOrderPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs\InternalOrderPositionListDto;

interface InternalOrdersApiInterface extends MoySkladApiInterface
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
    ): InternalOrderDto;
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
    ): MoySkladDtoCollection;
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
    ): AttributeMetaInfoDto;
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
    ): StateDto;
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
    ): MoySkladDtoCollection;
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
    ): InternalOrderPositionDto;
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
    ): MoySkladDtoCollection;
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
    ): void;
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
    ): MoySkladDtoCollection;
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
    ): void;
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
    ): void;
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
    ): void;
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
    ): MoySkladDtoCollection;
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
    ): InternalOrderDto;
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
    ): InternalOrderListDto;
    /**
     * Получает внутренний заказ через `getInternalOrderMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getInternalOrderMetadata(
        
    ): MetadataDto;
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
    ): AttributeMetaInfoListDto;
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
    ): AttributeMetaInfoDto;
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
    ): StateDto;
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
    ): InternalOrderPositionDto;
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
    ): InternalOrderPositionListDto;
    /**
     * Получает шаблон для внутренний заказ через `getInternalOrderTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/internalorder/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InternalOrderDto`.
     */
    public function getInternalOrderTemplate(
        
    ): InternalOrderDto;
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
    ): InternalOrderDto;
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
    ): AttributeMetaInfoDto;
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
    ): StateDto;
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
    ): InternalOrderPositionDto;
}
