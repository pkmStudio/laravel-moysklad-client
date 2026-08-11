<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\SalesReturns\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\DTOs\SalesReturnDto;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\DTOs\SalesReturnListDto;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\DTOs\SalesReturnPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\DTOs\SalesReturnPositionListDto;

interface SalesReturnsApiInterface extends MoySkladApiInterface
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
    ): SalesReturnDto;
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
    ): MoySkladDtoCollection;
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
    ): AttributeMetaInfoDto;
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
    ): SalesReturnPositionDto;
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
    ): MoySkladDtoCollection;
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
    ): void;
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
    ): MoySkladDtoCollection;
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
    ): void;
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
    ): void;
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
    ): void;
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
    ): MoySkladDtoCollection;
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
    ): SalesReturnDto;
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
    ): SalesReturnListDto;
    /**
     * Получает возврат покупателя через `getSalesReturnMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getSalesReturnMetadata(
        
    ): MetadataDto;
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
    ): AttributeMetaInfoListDto;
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
    ): AttributeMetaInfoDto;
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
    ): StateDto;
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
    ): SalesReturnPositionDto;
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
    ): SalesReturnPositionListDto;
    /**
     * Получает шаблон для возврат покупателя через `getSalesReturnTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/salesreturn/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `SalesReturnDto`.
     */
    public function getSalesReturnTemplate(
        
    ): SalesReturnDto;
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
    ): SalesReturnDto;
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
    ): AttributeMetaInfoDto;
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
    ): StateDto;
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
    ): SalesReturnPositionDto;
}
