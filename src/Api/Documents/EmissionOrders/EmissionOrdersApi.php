<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\EmissionOrders;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\Contracts\EmissionOrdersApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs\EmissionOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs\EmissionOrderListDto;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs\EmissionOrderPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs\EmissionOrderPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class EmissionOrdersApi extends AbstractDocumentsApi implements EmissionOrdersApiInterface
{

    /**
     * Создает заказ на эмиссию кодов маркировки через `createEmissionOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EmissionOrderDto`.
     */
    public function createEmissionOrder(
        EmissionOrderDto $emissionOrder,
        ?string $expand = null
    ): EmissionOrderDto {
        return $this->postDto(EntityType::EmissionOrder->endpoint(), $emissionOrder, compact('expand'), EmissionOrderDto::class);
    }
    /**
     * Создает заказ на эмиссию кодов маркировки пачкой через `createEmissionOrderBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<EmissionOrderDto>
     */
    public function createEmissionOrderBatch(
        MoySkladDtoCollection $emissionOrders,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::EmissionOrder->endpoint().'/batch', $emissionOrders, compact('expand'), EmissionOrderDto::class);
    }
    /**
     * Создает строки документа для заказ на эмиссию кодов маркировки через `createEmissionOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EmissionOrderPositionDto`.
     */
    public function createEmissionOrderPosition(
        string $id,
        EmissionOrderPositionDto $emissionOrderPosition,
        ?string $expand = null
    ): EmissionOrderPositionDto {
        return $this->postDto(EntityType::EmissionOrder->endpoint()."/${id}".'/positions', $emissionOrderPosition, compact('expand'), EmissionOrderPositionDto::class);
    }
    /**
     * Создает строки документа для заказ на эмиссию кодов маркировки через `createEmissionOrderPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<EmissionOrderPositionDto>
     */
    public function createEmissionOrderPositions(
        string $id,
        MoySkladDtoCollection $emissionOrderPositions,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::EmissionOrder->endpoint()."/${id}".'/positions'.'/batch', $emissionOrderPositions, compact('expand'), EmissionOrderPositionDto::class);
    }
    /**
     * Удаляет статус metadata для заказ на эмиссию кодов маркировки через `deleteEmissionOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteEmissionOrderMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::EmissionOrder->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Получает заказ на эмиссию кодов маркировки через `getEmissionOrderById`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EmissionOrderDto`.
     */
    public function getEmissionOrderById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): EmissionOrderDto {
        return $this->getDto(EntityType::EmissionOrder->endpoint()."/${id}", compact('expand', 'fields'), EmissionOrderDto::class);
    }
    /**
     * Получает заказ на эмиссию кодов маркировки через `getEmissionOrderList`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EmissionOrderListDto`.
     */
    public function getEmissionOrderList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): EmissionOrderListDto {
        return $this->getDto(EntityType::EmissionOrder->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), EmissionOrderListDto::class);
    }
    /**
     * Получает заказ на эмиссию кодов маркировки через `getEmissionOrderMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getEmissionOrderMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::EmissionOrder->endpoint().'/metadata', [], MetadataDto::class);
    }
    /**
     * Получает статус metadata для заказ на эмиссию кодов маркировки через `getEmissionOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getEmissionOrderMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::EmissionOrder->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает заказ на эмиссию кодов маркировки через `getEmissionOrderPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EmissionOrderPositionDto`.
     */
    public function getEmissionOrderPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): EmissionOrderPositionDto {
        return $this->getDto(EntityType::EmissionOrder->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand', 'fields'), EmissionOrderPositionDto::class);
    }
    /**
     * Получает строки документа для заказ на эмиссию кодов маркировки через `getEmissionOrderPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EmissionOrderPositionListDto`.
     */
    public function getEmissionOrderPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): EmissionOrderPositionListDto {
        return $this->getDto(EntityType::EmissionOrder->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand', 'fields'), EmissionOrderPositionListDto::class);
    }
    /**
     * Обновляет заказ на эмиссию кодов маркировки через `updateEmissionOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EmissionOrderDto`.
     */
    public function updateEmissionOrder(
        string $id,
        EmissionOrderDto $emissionOrder,
        ?string $expand = null,
        ?string $fields = null
    ): EmissionOrderDto {
        return $this->putDto(EntityType::EmissionOrder->endpoint()."/${id}", $emissionOrder, compact('expand', 'fields'), EmissionOrderDto::class);
    }
    /**
     * Обновляет статус metadata для заказ на эмиссию кодов маркировки через `updateEmissionOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateEmissionOrderMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::EmissionOrder->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
    /**
     * Обновляет строки документа для заказ на эмиссию кодов маркировки через `updateEmissionOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EmissionOrderPositionDto`.
     */
    public function updateEmissionOrderPosition(
        string $id,
        string $positionId,
        EmissionOrderPositionDto $emissionOrderPosition,
        ?string $expand = null,
        ?string $fields = null
    ): EmissionOrderPositionDto {
        return $this->putDto(EntityType::EmissionOrder->endpoint()."/${id}".'/positions'."/${positionId}", $emissionOrderPosition, compact('expand', 'fields'), EmissionOrderPositionDto::class);
    }
}
