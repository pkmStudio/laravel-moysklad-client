<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Inventories\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Inventories\DTOs\InventoryDto;
use PkmStudio\MoySkladClient\Api\Documents\Inventories\DTOs\InventoryListDto;
use PkmStudio\MoySkladClient\Api\Documents\Inventories\DTOs\InventoryPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\Inventories\DTOs\InventoryPositionListDto;

interface InventoriesApiInterface extends MoySkladApiInterface
{

    /**
     * Создает или выполняет инвентаризацию через `addInventoryFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addInventoryFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection;
    /**
     * Создает или выполняет инвентаризацию через `createInventoriesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<InventoryDto>
     */
    public function createInventoriesBatch(
        MoySkladDtoCollection $inventories,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает или выполняет инвентаризацию через `createInventory`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InventoryDto`.
     */
    public function createInventory(
        InventoryDto $inventory,
        ?string $expand = null
    ): InventoryDto;
    /**
     * Создает или выполняет инвентаризацию через `createInventoryMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createInventoryMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает или выполняет инвентаризацию через `createInventoryMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createInventoryMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает или выполняет инвентаризацию через `createInventoryMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createInventoryMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection;
    /**
     * Создает или выполняет инвентаризацию через `createInventoryPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InventoryPositionDto`.
     */
    public function createInventoryPosition(
        string $id,
        InventoryPositionDto $inventoryPosition,
        ?string $expand = null
    ): InventoryPositionDto;
    /**
     * Создает или выполняет инвентаризацию через `createInventoryPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<InventoryPositionDto>
     */
    public function createInventoryPositions(
        string $id,
        MoySkladDtoCollection $inventoryPositions,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает или выполняет инвентаризацию через `deleteInventoriesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteInventoriesBatch(
        MoySkladDtoCollection $inventories
    ): MoySkladDtoCollection;
    /**
     * Удаляет инвентаризацию через `deleteInventory`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInventory(
        string $id
    ): void;
    /**
     * Удаляет инвентаризацию через `deleteInventoryFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInventoryFile(
        string $id,
        string $fileId
    ): void;
    /**
     * Удаляет инвентаризацию через `deleteInventoryMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInventoryMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет инвентаризацию через `deleteInventoryMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInventoryMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет инвентаризацию через `deleteInventoryPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInventoryPosition(
        string $id,
        string $positionId
    ): void;
    /**
     * Создает или выполняет инвентаризацию через `deleteInventoryPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteInventoryPositionsBatch(
        string $id,
        MoySkladDtoCollection $inventoryPositions
    ): MoySkladDtoCollection;
    /**
     * Получает инвентаризацию через `getInventoryById`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InventoryDto`.
     */
    public function getInventoryById(
        string $id,
        ?string $expand = null
    ): InventoryDto;
    /**
     * Получает инвентаризацию через `getInventoryFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getInventoryFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto;
    /**
     * Получает инвентаризацию через `getInventoryList`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InventoryListDto`.
     */
    public function getInventoryList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): InventoryListDto;
    /**
     * Получает инвентаризацию через `getInventoryMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getInventoryMetadata(
        ?string $expand = null
    ): MetadataDto;
    /**
     * Получает инвентаризацию через `getInventoryMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getInventoryMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает инвентаризацию через `getInventoryMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getInventoryMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает инвентаризацию через `getInventoryMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getInventoryMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает инвентаризацию через `getInventoryPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InventoryPositionDto`.
     */
    public function getInventoryPositionById(
        string $id,
        string $positionId,
        ?string $expand = null
    ): InventoryPositionDto;
    /**
     * Получает инвентаризацию через `getInventoryPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InventoryPositionListDto`.
     */
    public function getInventoryPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null
    ): InventoryPositionListDto;
    /**
     * Обновляет или формирует инвентаризацию через `getInventoryTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InventoryDto`.
     */
    public function getInventoryTemplate(
        
    ): InventoryDto;
    /**
     * Обновляет или формирует инвентаризацию через `recalculateInventoryCalculatedQuantity`.
     *
     * Шаги:
     * 1. Собирает path `rpc/inventory/{id}/recalcCalculatedQuantity` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function recalculateInventoryCalculatedQuantity(
        string $id
    ): void;
    /**
     * Обновляет или формирует инвентаризацию через `updateInventory`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InventoryDto`.
     */
    public function updateInventory(
        string $id,
        InventoryDto $inventory,
        ?string $expand = null
    ): InventoryDto;
    /**
     * Обновляет или формирует инвентаризацию через `updateInventoryMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateInventoryMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет или формирует инвентаризацию через `updateInventoryMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateInventoryMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет или формирует инвентаризацию через `updateInventoryPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/inventory/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InventoryPositionDto`.
     */
    public function updateInventoryPosition(
        string $id,
        string $positionId,
        InventoryPositionDto $inventoryPosition,
        ?string $expand = null
    ): InventoryPositionDto;
}
