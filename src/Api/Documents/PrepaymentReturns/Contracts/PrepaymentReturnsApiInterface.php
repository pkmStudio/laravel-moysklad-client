<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs\PrepaymentReturnDto;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs\PrepaymentReturnListDto;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs\PrepaymentReturnPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs\PrepaymentReturnPositionListDto;

interface PrepaymentReturnsApiInterface extends MoySkladApiInterface
{

    /**
     * Создает или выполняет возврат предоплаты через `createPrepaymentReturnMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createPrepaymentReturnMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает или выполняет возврат предоплаты через `createPrepaymentReturnMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createPrepaymentReturnMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает или выполняет возврат предоплаты через `createPrepaymentReturnMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createPrepaymentReturnMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection;
    /**
     * Удаляет возврат предоплаты через `deletePrepaymentReturn`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePrepaymentReturn(
        string $id
    ): void;
    /**
     * Удаляет возврат предоплаты через `deletePrepaymentReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePrepaymentReturnMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет возврат предоплаты через `deletePrepaymentReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePrepaymentReturnMetadataStateById(
        string $id
    ): void;
    /**
     * Получает возврат предоплаты через `getPrepaymentReturnById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PrepaymentReturnDto`.
     */
    public function getPrepaymentReturnById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): PrepaymentReturnDto;
    /**
     * Получает возврат предоплаты через `getPrepaymentReturnList`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PrepaymentReturnListDto`.
     */
    public function getPrepaymentReturnList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): PrepaymentReturnListDto;
    /**
     * Получает возврат предоплаты через `getPrepaymentReturnMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getPrepaymentReturnMetadata(
        
    ): MetadataDto;
    /**
     * Получает возврат предоплаты через `getPrepaymentReturnMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getPrepaymentReturnMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает возврат предоплаты через `getPrepaymentReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getPrepaymentReturnMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает возврат предоплаты через `getPrepaymentReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getPrepaymentReturnMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает возврат предоплаты через `getPrepaymentReturnPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PrepaymentReturnPositionDto`.
     */
    public function getPrepaymentReturnPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): PrepaymentReturnPositionDto;
    /**
     * Получает возврат предоплаты через `getPrepaymentReturnPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PrepaymentReturnPositionListDto`.
     */
    public function getPrepaymentReturnPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): PrepaymentReturnPositionListDto;
    /**
     * Обновляет или формирует возврат предоплаты через `updatePrepaymentReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updatePrepaymentReturnMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет или формирует возврат предоплаты через `updatePrepaymentReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updatePrepaymentReturnMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
}
