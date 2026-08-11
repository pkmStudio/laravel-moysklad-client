<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailDemands;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\Contracts\RetailDemandsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\DTOs\RetailDemandDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\DTOs\RetailDemandListDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\DTOs\RetailDemandPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\DTOs\RetailDemandPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class RetailDemandsApi extends AbstractDocumentsApi implements RetailDemandsApiInterface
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
    ): RetailDemandDto {
        return $this->postDto(EntityType::RetailDemand->endpoint(), $retailDemand, compact('expand'), RetailDemandDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailDemand->endpoint().'/batch', $retailDemands, compact('expand'), RetailDemandDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::RetailDemand->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->postDto(EntityType::RetailDemand->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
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
    ): RetailDemandPositionDto {
        return $this->postDto(EntityType::RetailDemand->endpoint()."/${id}".'/positions', $retailDemandPosition, compact('expand'), RetailDemandPositionDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailDemand->endpoint()."/${id}".'/positions'.'/batch', $retailDemandPositions, compact('expand'), RetailDemandPositionDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::RetailDemand->endpoint()."/${id}", []);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailDemand->endpoint().'/delete', $retailDemands, [], DeleteResultDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::RetailDemand->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::RetailDemand->endpoint().'/metadata'.'/states'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::RetailDemand->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'));
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailDemand->endpoint()."/${id}".'/positions'.'/delete', $retailDemandPositions, [], DeleteResultDto::class);
    }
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
    ): RetailDemandDto {
        return $this->getDto(EntityType::RetailDemand->endpoint()."/${id}", compact('expand', 'fields'), RetailDemandDto::class);
    }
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
    ): RetailDemandListDto {
        return $this->getDto(EntityType::RetailDemand->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), RetailDemandListDto::class);
    }
    /**
     * Получает розничную продажу через `getRetailDemandMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getRetailDemandMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::RetailDemand->endpoint().'/metadata', [], MetadataDto::class);
    }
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
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::RetailDemand->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::RetailDemand->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->getDto(EntityType::RetailDemand->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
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
    ): RetailDemandPositionDto {
        return $this->getDto(EntityType::RetailDemand->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand', 'fields'), RetailDemandPositionDto::class);
    }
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
    ): RetailDemandPositionListDto {
        return $this->getDto(EntityType::RetailDemand->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand', 'fields'), RetailDemandPositionListDto::class);
    }
    /**
     * Получает шаблон для розничную продажу через `getRetailDemandTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildemand/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDemandDto`.
     */
    public function getRetailDemandTemplate(
        
    ): RetailDemandDto {
        return $this->putDto(EntityType::RetailDemand->endpoint().'/new', null, [], RetailDemandDto::class);
    }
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
    ): RetailDemandDto {
        return $this->putDto(EntityType::RetailDemand->endpoint()."/${id}", $retailDemand, compact('expand', 'fields'), RetailDemandDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::RetailDemand->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->putDto(EntityType::RetailDemand->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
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
    ): RetailDemandPositionDto {
        return $this->putDto(EntityType::RetailDemand->endpoint()."/${id}".'/positions'."/${positionId}", $retailDemandPosition, compact('expand', 'fields'), RetailDemandPositionDto::class);
    }
}
