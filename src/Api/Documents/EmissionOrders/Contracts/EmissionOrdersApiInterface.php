<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs\EmissionOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs\EmissionOrderListDto;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs\EmissionOrderPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs\EmissionOrderPositionListDto;

interface EmissionOrdersApiInterface extends MoySkladApiInterface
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
    ): EmissionOrderDto;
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
    ): MoySkladDtoCollection;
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
    ): EmissionOrderPositionDto;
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
    ): MoySkladDtoCollection;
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
    ): void;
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
    ): EmissionOrderDto;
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
    ): EmissionOrderListDto;
    /**
     * Получает заказ на эмиссию кодов маркировки через `getEmissionOrderMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/emissionorder/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getEmissionOrderMetadata(
        
    ): MetadataDto;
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
    ): StateDto;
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
    ): EmissionOrderPositionDto;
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
    ): EmissionOrderPositionListDto;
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
    ): EmissionOrderDto;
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
    ): StateDto;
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
    ): EmissionOrderPositionDto;
}
