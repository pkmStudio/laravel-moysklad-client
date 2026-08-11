<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Supplies\Contracts;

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
use PkmStudio\MoySkladClient\Api\Documents\Supplies\DTOs\SupplyDto;
use PkmStudio\MoySkladClient\Api\Documents\Supplies\DTOs\SupplyListDto;
use PkmStudio\MoySkladClient\Api\Documents\Supplies\DTOs\SupplyPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\Supplies\DTOs\SupplyPositionListDto;

interface SuppliesApiInterface extends MoySkladApiInterface
{

    /**
     * Добавляет файлы для приемку через `addSupplyFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addSupplyFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection;
    /**
     * Создает приемку через `createSupply`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SupplyDto`.
     */
    public function createSupply(
        SupplyDto $supply,
        ?string $expand = null
    ): SupplyDto;
    /**
     * Создает приемку пачкой через `createSupplyBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<SupplyDto>
     */
    public function createSupplyBatch(
        MoySkladDtoCollection $supplies,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает дополнительное поле metadata для приемку через `createSupplyMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createSupplyMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает статус metadata для приемку через `createSupplyMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createSupplyMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает статусы metadata для приемку пачкой через `createSupplyMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createSupplyMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection;
    /**
     * Создает строки документа для приемку через `createSupplyPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SupplyPositionDto`.
     */
    public function createSupplyPosition(
        string $id,
        SupplyPositionDto $supplyPosition,
        ?string $expand = null
    ): SupplyPositionDto;
    /**
     * Создает строки документа для приемку через `createSupplyPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<SupplyPositionDto>
     */
    public function createSupplyPositions(
        string $id,
        MoySkladDtoCollection $supplyPositions,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Удаляет приемку через `deleteSupply`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteSupply(
        string $id
    ): void;
    /**
     * Удаляет приемку пачкой через `deleteSupplyBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteSupplyBatch(
        MoySkladDtoCollection $supplies
    ): MoySkladDtoCollection;
    /**
     * Удаляет приемку через `deleteSupplyFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteSupplyFile(
        string $id,
        string $fileId
    ): void;
    /**
     * Удаляет дополнительное поле metadata для приемку через `deleteSupplyMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteSupplyMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет статус metadata для приемку через `deleteSupplyMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteSupplyMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет строки документа для приемку через `deleteSupplyPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteSupplyPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void;
    /**
     * Удаляет строки документа для приемку через `deleteSupplyPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteSupplyPositions(
        string $id,
        MoySkladDtoCollection $supplyPositions
    ): MoySkladDtoCollection;
    /**
     * Получает приемку через `getSupplyById`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SupplyDto`.
     */
    public function getSupplyById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): SupplyDto;
    /**
     * Получает приемку через `getSupplyFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getSupplyFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto;
    /**
     * Получает приемку через `getSupplyList`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SupplyListDto`.
     */
    public function getSupplyList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): SupplyListDto;
    /**
     * Получает приемку через `getSupplyMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getSupplyMetadata(
        ?string $expand = null
    ): MetadataDto;
    /**
     * Получает дополнительное поле metadata для приемку через `getSupplyMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getSupplyMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает дополнительное поле metadata для приемку через `getSupplyMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getSupplyMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает статус metadata для приемку через `getSupplyMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getSupplyMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает приемку через `getSupplyPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SupplyPositionDto`.
     */
    public function getSupplyPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): SupplyPositionDto;
    /**
     * Получает строки документа для приемку через `getSupplyPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SupplyPositionListDto`.
     */
    public function getSupplyPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): SupplyPositionListDto;
    /**
     * Получает шаблон для приемку через `getSupplyTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SupplyDto`.
     */
    public function getSupplyTemplate(
        
    ): SupplyDto;
    /**
     * Обновляет приемку через `updateSupply`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SupplyDto`.
     */
    public function updateSupply(
        string $id,
        SupplyDto $supply,
        ?string $expand = null,
        ?string $fields = null
    ): SupplyDto;
    /**
     * Обновляет дополнительное поле metadata для приемку через `updateSupplyMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateSupplyMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет статус metadata для приемку через `updateSupplyMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateSupplyMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет строки документа для приемку через `updateSupplyPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/supply/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SupplyPositionDto`.
     */
    public function updateSupplyPosition(
        string $id,
        string $positionId,
        SupplyPositionDto $supplyPosition,
        ?string $expand = null,
        ?string $fields = null
    ): SupplyPositionDto;
}
