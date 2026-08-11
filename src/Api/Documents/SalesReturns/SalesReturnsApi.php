<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\SalesReturns;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\Contracts\SalesReturnsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\DTOs\SalesReturnDto;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\DTOs\SalesReturnListDto;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\DTOs\SalesReturnPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\DTOs\SalesReturnPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class SalesReturnsApi extends AbstractDocumentsApi implements SalesReturnsApiInterface
{

    /**
     * Создает возврат покупателя через `createSalesReturn`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SalesReturnDto`.
     */
    public function createSalesReturn(
        SalesReturnDto $salesReturn,
        ?string $expand = null
    ): SalesReturnDto {
        return $this->postDto(EntityType::SalesReturn->endpoint(), $salesReturn, compact('expand'), SalesReturnDto::class);
    }
    /**
     * Создает возврат покупателя пачкой через `createSalesReturnBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<SalesReturnDto>
     */
    public function createSalesReturnBatch(
        MoySkladDtoCollection $salesReturns,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::SalesReturn->endpoint().'/batch', $salesReturns, compact('expand'), SalesReturnDto::class);
    }
    /**
     * Создает дополнительное поле metadata для возврат покупателя через `createSalesReturnMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createSalesReturnMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::SalesReturn->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает строки документа для возврат покупателя через `createSalesReturnPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SalesReturnPositionDto`.
     */
    public function createSalesReturnPosition(
        string $id,
        SalesReturnPositionDto $salesReturnPosition,
        ?string $expand = null
    ): SalesReturnPositionDto {
        return $this->postDto(EntityType::SalesReturn->endpoint()."/${id}".'/positions', $salesReturnPosition, compact('expand'), SalesReturnPositionDto::class);
    }
    /**
     * Создает строки документа для возврат покупателя через `createSalesReturnPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<SalesReturnPositionDto>
     */
    public function createSalesReturnPositions(
        string $id,
        MoySkladDtoCollection $salesReturnPositions,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::SalesReturn->endpoint()."/${id}".'/positions'.'/batch', $salesReturnPositions, compact('expand'), SalesReturnPositionDto::class);
    }
    /**
     * Удаляет возврат покупателя через `deleteSalesReturn`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteSalesReturn(
        string $id
    ): void {
        $this->deleteVoid(EntityType::SalesReturn->endpoint()."/${id}", []);
    }
    /**
     * Удаляет возврат покупателя пачкой через `deleteSalesReturnBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteSalesReturnBatch(
        MoySkladDtoCollection $salesReturns
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::SalesReturn->endpoint().'/delete', $salesReturns, [], DeleteResultDto::class);
    }
    /**
     * Удаляет дополнительное поле metadata для возврат покупателя через `deleteSalesReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteSalesReturnMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::SalesReturn->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для возврат покупателя через `deleteSalesReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteSalesReturnMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::SalesReturn->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Удаляет строки документа для возврат покупателя через `deleteSalesReturnPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteSalesReturnPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void {
        $this->deleteVoid(EntityType::SalesReturn->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'));
    }
    /**
     * Удаляет строки документа для возврат покупателя пачкой через `deleteSalesReturnPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteSalesReturnPositionsBatch(
        string $id,
        MoySkladDtoCollection $salesReturnPositions
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::SalesReturn->endpoint()."/${id}".'/positions'.'/delete', $salesReturnPositions, [], DeleteResultDto::class);
    }
    /**
     * Получает возврат покупателя через `getSalesReturnById`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SalesReturnDto`.
     */
    public function getSalesReturnById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): SalesReturnDto {
        return $this->getDto(EntityType::SalesReturn->endpoint()."/${id}", compact('expand', 'fields'), SalesReturnDto::class);
    }
    /**
     * Получает возврат покупателя через `getSalesReturnList`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SalesReturnListDto`.
     */
    public function getSalesReturnList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): SalesReturnListDto {
        return $this->getDto(EntityType::SalesReturn->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), SalesReturnListDto::class);
    }
    /**
     * Получает возврат покупателя через `getSalesReturnMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getSalesReturnMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::SalesReturn->endpoint().'/metadata', [], MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для возврат покупателя через `getSalesReturnMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getSalesReturnMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::SalesReturn->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для возврат покупателя через `getSalesReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getSalesReturnMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::SalesReturn->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для возврат покупателя через `getSalesReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getSalesReturnMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::SalesReturn->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает возврат покупателя через `getSalesReturnPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SalesReturnPositionDto`.
     */
    public function getSalesReturnPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): SalesReturnPositionDto {
        return $this->getDto(EntityType::SalesReturn->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand', 'fields'), SalesReturnPositionDto::class);
    }
    /**
     * Получает строки документа для возврат покупателя через `getSalesReturnPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SalesReturnPositionListDto`.
     */
    public function getSalesReturnPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): SalesReturnPositionListDto {
        return $this->getDto(EntityType::SalesReturn->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand', 'fields'), SalesReturnPositionListDto::class);
    }
    /**
     * Получает шаблон для возврат покупателя через `getSalesReturnTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SalesReturnDto`.
     */
    public function getSalesReturnTemplate(
        
    ): SalesReturnDto {
        return $this->putDto(EntityType::SalesReturn->endpoint().'/new', null, [], SalesReturnDto::class);
    }
    /**
     * Обновляет возврат покупателя через `updateSalesReturn`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SalesReturnDto`.
     */
    public function updateSalesReturn(
        string $id,
        SalesReturnDto $salesReturn,
        ?string $expand = null,
        ?string $fields = null
    ): SalesReturnDto {
        return $this->putDto(EntityType::SalesReturn->endpoint()."/${id}", $salesReturn, compact('expand', 'fields'), SalesReturnDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для возврат покупателя через `updateSalesReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateSalesReturnMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::SalesReturn->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для возврат покупателя через `updateSalesReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateSalesReturnMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::SalesReturn->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
    /**
     * Обновляет строки документа для возврат покупателя через `updateSalesReturnPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SalesReturnPositionDto`.
     */
    public function updateSalesReturnPosition(
        string $id,
        string $positionId,
        SalesReturnPositionDto $salesReturnPosition,
        ?string $expand = null,
        ?string $fields = null
    ): SalesReturnPositionDto {
        return $this->putDto(EntityType::SalesReturn->endpoint()."/${id}".'/positions'."/${positionId}", $salesReturnPosition, compact('expand', 'fields'), SalesReturnPositionDto::class);
    }
}
