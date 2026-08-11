<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailDemands\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\DTOs\RetailDemandDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\DTOs\RetailDemandListDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\DTOs\RetailDemandPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\DTOs\RetailDemandPositionListDto;

interface RetailDemandsApiInterface extends MoySkladApiInterface
{

    /**
     * Создает розничную продажу через `createRetailDemand`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDemandDto`.
     */
    public function createRetailDemand(
        RetailDemandDto $retailDemand,
        ?string $expand = null
    ): RetailDemandDto;
    /**
     * Создает розничную продажу пачкой через `createRetailDemandBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<RetailDemandDto>
     */
    public function createRetailDemandBatch(
        MoySkladDtoCollection $retailDemands,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает дополнительное поле metadata для розничную продажу через `createRetailDemandMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createRetailDemandMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает статус metadata для розничную продажу через `createRetailDemandMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createRetailDemandMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает строки документа для розничную продажу через `createRetailDemandPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDemandPositionDto`.
     */
    public function createRetailDemandPosition(
        string $id,
        RetailDemandPositionDto $retailDemandPosition,
        ?string $expand = null
    ): RetailDemandPositionDto;
    /**
     * Создает строки документа для розничную продажу через `createRetailDemandPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<RetailDemandPositionDto>
     */
    public function createRetailDemandPositions(
        string $id,
        MoySkladDtoCollection $retailDemandPositions,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Удаляет розничную продажу через `deleteRetailDemand`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailDemand(
        string $id
    ): void;
    /**
     * Удаляет розничную продажу пачкой через `deleteRetailDemandBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteRetailDemandBatch(
        MoySkladDtoCollection $retailDemands
    ): MoySkladDtoCollection;
    /**
     * Удаляет дополнительное поле metadata для розничную продажу через `deleteRetailDemandMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailDemandMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет статус metadata для розничную продажу через `deleteRetailDemandMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailDemandMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет строки документа для розничную продажу через `deleteRetailDemandPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailDemandPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void;
    /**
     * Удаляет строки документа для розничную продажу пачкой через `deleteRetailDemandPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteRetailDemandPositionsBatch(
        string $id,
        MoySkladDtoCollection $retailDemandPositions
    ): MoySkladDtoCollection;
    /**
     * Получает розничную продажу через `getRetailDemandById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDemandDto`.
     */
    public function getRetailDemandById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): RetailDemandDto;
    /**
     * Получает розничную продажу через `getRetailDemandList`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDemandListDto`.
     */
    public function getRetailDemandList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): RetailDemandListDto;
    /**
     * Получает розничную продажу через `getRetailDemandMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getRetailDemandMetadata(
        
    ): MetadataDto;
    /**
     * Получает дополнительное поле metadata для розничную продажу через `getRetailDemandMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getRetailDemandMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает дополнительное поле metadata для розничную продажу через `getRetailDemandMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getRetailDemandMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает статус metadata для розничную продажу через `getRetailDemandMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getRetailDemandMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает розничную продажу через `getRetailDemandPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDemandPositionDto`.
     */
    public function getRetailDemandPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): RetailDemandPositionDto;
    /**
     * Получает строки документа для розничную продажу через `getRetailDemandPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDemandPositionListDto`.
     */
    public function getRetailDemandPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): RetailDemandPositionListDto;
    /**
     * Получает шаблон для розничную продажу через `getRetailDemandTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDemandDto`.
     */
    public function getRetailDemandTemplate(
        
    ): RetailDemandDto;
    /**
     * Обновляет розничную продажу через `updateRetailDemand`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDemandDto`.
     */
    public function updateRetailDemand(
        string $id,
        RetailDemandDto $retailDemand,
        ?string $expand = null,
        ?string $fields = null
    ): RetailDemandDto;
    /**
     * Обновляет дополнительное поле metadata для розничную продажу через `updateRetailDemandMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateRetailDemandMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет статус metadata для розничную продажу через `updateRetailDemandMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateRetailDemandMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет строки документа для розничную продажу через `updateRetailDemandPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDemandPositionDto`.
     */
    public function updateRetailDemandPosition(
        string $id,
        string $positionId,
        RetailDemandPositionDto $retailDemandPosition,
        ?string $expand = null,
        ?string $fields = null
    ): RetailDemandPositionDto;
}
