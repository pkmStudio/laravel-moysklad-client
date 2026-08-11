<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\Contracts\RetailSalesReturnsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\DTOs\RetailSalesReturnDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\DTOs\RetailSalesReturnListDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\DTOs\RetailSalesReturnPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\DTOs\RetailSalesReturnPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class RetailSalesReturnsApi extends AbstractDocumentsApi implements RetailSalesReturnsApiInterface
{

    /**
     * Создает розничный возврат через `createRetailSalesReturn`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailSalesReturnDto`.
     */
    public function createRetailSalesReturn(
        RetailSalesReturnDto $retailSalesReturn,
        ?string $expand = null
    ): RetailSalesReturnDto {
        return $this->postDto(EntityType::RetailSalesReturn->endpoint(), $retailSalesReturn, compact('expand'), RetailSalesReturnDto::class);
    }
    /**
     * Создает дополнительное поле metadata для розничный возврат через `createRetailSalesReturnMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createRetailSalesReturnMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::RetailSalesReturn->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает строки документа для розничный возврат через `createRetailSalesReturnPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailSalesReturnPositionDto`.
     */
    public function createRetailSalesReturnPosition(
        string $id,
        RetailSalesReturnPositionDto $retailSalesReturnPosition,
        ?string $expand = null
    ): RetailSalesReturnPositionDto {
        return $this->postDto(EntityType::RetailSalesReturn->endpoint()."/${id}".'/positions', $retailSalesReturnPosition, compact('expand'), RetailSalesReturnPositionDto::class);
    }
    /**
     * Создает строки документа для розничный возврат через `createRetailSalesReturnPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<RetailSalesReturnPositionDto>
     */
    public function createRetailSalesReturnPositions(
        string $id,
        MoySkladDtoCollection $retailSalesReturnPositions,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailSalesReturn->endpoint()."/${id}".'/positions'.'/batch', $retailSalesReturnPositions, compact('expand'), RetailSalesReturnPositionDto::class);
    }
    /**
     * Создает розничный возврат пачкой через `createRetailSalesReturnsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<RetailSalesReturnDto>
     */
    public function createRetailSalesReturnsBatch(
        MoySkladDtoCollection $retailSalesReturns,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailSalesReturn->endpoint().'/batch', $retailSalesReturns, compact('expand'), RetailSalesReturnDto::class);
    }
    /**
     * Удаляет розничный возврат через `deleteRetailSalesReturn`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailSalesReturn(
        string $id
    ): void {
        $this->deleteVoid(EntityType::RetailSalesReturn->endpoint()."/${id}", []);
    }
    /**
     * Удаляет дополнительное поле metadata для розничный возврат через `deleteRetailSalesReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailSalesReturnMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::RetailSalesReturn->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для розничный возврат через `deleteRetailSalesReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailSalesReturnMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::RetailSalesReturn->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Удаляет строки документа для розничный возврат через `deleteRetailSalesReturnPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailSalesReturnPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void {
        $this->deleteVoid(EntityType::RetailSalesReturn->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'));
    }
    /**
     * Удаляет строки документа для розничный возврат пачкой через `deleteRetailSalesReturnPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteRetailSalesReturnPositionsBatch(
        string $id,
        MoySkladDtoCollection $retailSalesReturnPositions
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailSalesReturn->endpoint()."/${id}".'/positions'.'/delete', $retailSalesReturnPositions, [], DeleteResultDto::class);
    }
    /**
     * Получает розничный возврат через `getRetailSalesReturnById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailSalesReturnDto`.
     */
    public function getRetailSalesReturnById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): RetailSalesReturnDto {
        return $this->getDto(EntityType::RetailSalesReturn->endpoint()."/${id}", compact('expand', 'fields'), RetailSalesReturnDto::class);
    }
    /**
     * Получает розничный возврат через `getRetailSalesReturnMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getRetailSalesReturnMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::RetailSalesReturn->endpoint().'/metadata', [], MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для розничный возврат через `getRetailSalesReturnMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getRetailSalesReturnMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::RetailSalesReturn->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для розничный возврат через `getRetailSalesReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getRetailSalesReturnMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::RetailSalesReturn->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для розничный возврат через `getRetailSalesReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getRetailSalesReturnMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::RetailSalesReturn->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает розничный возврат через `getRetailSalesReturnPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailSalesReturnPositionDto`.
     */
    public function getRetailSalesReturnPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): RetailSalesReturnPositionDto {
        return $this->getDto(EntityType::RetailSalesReturn->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand', 'fields'), RetailSalesReturnPositionDto::class);
    }
    /**
     * Получает строки документа для розничный возврат через `getRetailSalesReturnPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailSalesReturnPositionListDto`.
     */
    public function getRetailSalesReturnPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): RetailSalesReturnPositionListDto {
        return $this->getDto(EntityType::RetailSalesReturn->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand', 'fields'), RetailSalesReturnPositionListDto::class);
    }
    /**
     * Получает шаблон для розничный возврат через `getRetailSalesReturnTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailSalesReturnDto`.
     */
    public function getRetailSalesReturnTemplate(
        
    ): RetailSalesReturnDto {
        return $this->putDto(EntityType::RetailSalesReturn->endpoint().'/new', null, [], RetailSalesReturnDto::class);
    }
    /**
     * Получает розничный возврат через `getRetailSalesReturns`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailSalesReturnListDto`.
     */
    public function getRetailSalesReturns(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): RetailSalesReturnListDto {
        return $this->getDto(EntityType::RetailSalesReturn->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), RetailSalesReturnListDto::class);
    }
    /**
     * Обновляет розничный возврат через `updateRetailSalesReturn`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailSalesReturnDto`.
     */
    public function updateRetailSalesReturn(
        string $id,
        RetailSalesReturnDto $retailSalesReturn,
        ?string $expand = null,
        ?string $fields = null
    ): RetailSalesReturnDto {
        return $this->putDto(EntityType::RetailSalesReturn->endpoint()."/${id}", $retailSalesReturn, compact('expand', 'fields'), RetailSalesReturnDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для розничный возврат через `updateRetailSalesReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateRetailSalesReturnMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::RetailSalesReturn->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для розничный возврат через `updateRetailSalesReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateRetailSalesReturnMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::RetailSalesReturn->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
    /**
     * Обновляет строки документа для розничный возврат через `updateRetailSalesReturnPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailsalesreturn/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailSalesReturnPositionDto`.
     */
    public function updateRetailSalesReturnPosition(
        string $id,
        string $positionId,
        RetailSalesReturnPositionDto $retailSalesReturnPosition,
        ?string $expand = null,
        ?string $fields = null
    ): RetailSalesReturnPositionDto {
        return $this->putDto(EntityType::RetailSalesReturn->endpoint()."/${id}".'/positions'."/${positionId}", $retailSalesReturnPosition, compact('expand', 'fields'), RetailSalesReturnPositionDto::class);
    }
}
