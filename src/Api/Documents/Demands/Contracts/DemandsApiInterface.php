<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Demands\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs\DemandDto;
use PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs\DemandListDto;
use PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs\DemandPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs\DemandPositionListDto;

interface DemandsApiInterface extends MoySkladApiInterface
{

    /**
     * Создает или выполняет отгрузку через `createDemand`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandDto`.
     */
    public function createDemand(
        DemandDto $demand,
        ?string $expand = null
    ): DemandDto;
    /**
     * Создает или выполняет отгрузку через `createDemandBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DemandDto>
     */
    public function createDemandBatch(
        MoySkladDtoCollection $demands,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает или выполняет отгрузку через `createDemandMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createDemandMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает или выполняет отгрузку через `createDemandPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandPositionDto`.
     */
    public function createDemandPosition(
        string $id,
        DemandPositionDto $demandPosition,
        ?string $expand = null
    ): DemandPositionDto;
    /**
     * Создает или выполняет отгрузку через `createDemandPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DemandPositionDto>
     */
    public function createDemandPositions(
        string $id,
        MoySkladDtoCollection $demandPositions,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Удаляет отгрузку через `deleteDemand`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteDemand(
        string $id
    ): void;
    /**
     * Создает или выполняет отгрузку через `deleteDemandBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteDemandBatch(
        MoySkladDtoCollection $demands
    ): MoySkladDtoCollection;
    /**
     * Удаляет отгрузку через `deleteDemandMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteDemandMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет отгрузку через `deleteDemandMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteDemandMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет отгрузку через `deleteDemandPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteDemandPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void;
    /**
     * Создает или выполняет отгрузку через `deleteDemandPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteDemandPositionsBatch(
        string $id,
        MoySkladDtoCollection $demandPositions
    ): MoySkladDtoCollection;
    /**
     * Получает отгрузку через `getDemandById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandDto`.
     */
    public function getDemandById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): DemandDto;
    /**
     * Получает отгрузку через `getDemandList`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandListDto`.
     */
    public function getDemandList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): DemandListDto;
    /**
     * Получает отгрузку через `getDemandMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getDemandMetadata(
        
    ): MetadataDto;
    /**
     * Получает отгрузку через `getDemandMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getDemandMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает отгрузку через `getDemandMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getDemandMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает отгрузку через `getDemandMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getDemandMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает отгрузку через `getDemandPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandPositionDto`.
     */
    public function getDemandPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): DemandPositionDto;
    /**
     * Получает отгрузку через `getDemandPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandPositionListDto`.
     */
    public function getDemandPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): DemandPositionListDto;
    /**
     * Обновляет или формирует отгрузку через `getDemandTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandDto`.
     */
    public function getDemandTemplate(
        
    ): DemandDto;
    /**
     * Обновляет или формирует отгрузку через `updateDemand`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandDto`.
     */
    public function updateDemand(
        string $id,
        DemandDto $demand,
        ?string $expand = null,
        ?string $fields = null
    ): DemandDto;
    /**
     * Обновляет или формирует отгрузку через `updateDemandMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateDemandMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет или формирует отгрузку через `updateDemandMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateDemandMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет или формирует отгрузку через `updateDemandPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandPositionDto`.
     */
    public function updateDemandPosition(
        string $id,
        string $positionId,
        DemandPositionDto $demandPosition,
        ?string $expand = null,
        ?string $fields = null
    ): DemandPositionDto;
}
