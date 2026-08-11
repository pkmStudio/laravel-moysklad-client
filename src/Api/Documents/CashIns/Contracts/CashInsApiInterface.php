<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CashIns\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\CashIns\DTOs\CashInDto;
use PkmStudio\MoySkladClient\Api\Documents\CashIns\DTOs\CashInListDto;

interface CashInsApiInterface extends MoySkladApiInterface
{

    /**
     * Создает или выполняет приходный ордер через `createCashIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CashInDto`.
     */
    public function createCashIn(
        CashInDto $cashIn,
        ?string $expand = null
    ): CashInDto;
    /**
     * Создает или выполняет приходный ордер через `createCashInBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<CashInDto>
     */
    public function createCashInBatch(
        MoySkladDtoCollection $cashIns,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает или выполняет приходный ордер через `createCashInMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createCashInMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает или выполняет приходный ордер через `createCashInMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createCashInMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает или выполняет приходный ордер через `createCashInMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createCashInMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection;
    /**
     * Удаляет приходный ордер через `deleteCashIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCashIn(
        string $id
    ): void;
    /**
     * Создает или выполняет приходный ордер через `deleteCashInBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteCashInBatch(
        MoySkladDtoCollection $cashIns
    ): MoySkladDtoCollection;
    /**
     * Удаляет приходный ордер через `deleteCashInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCashInMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет приходный ордер через `deleteCashInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCashInMetadataStateById(
        string $id
    ): void;
    /**
     * Получает приходный ордер через `getCashInById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CashInDto`.
     */
    public function getCashInById(
        string $id,
        ?string $expand = null
    ): CashInDto;
    /**
     * Получает приходный ордер через `getCashInList`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CashInListDto`.
     */
    public function getCashInList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): CashInListDto;
    /**
     * Получает приходный ордер через `getCashInMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getCashInMetadata(
        
    ): MetadataDto;
    /**
     * Получает приходный ордер через `getCashInMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getCashInMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает приходный ордер через `getCashInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getCashInMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает приходный ордер через `getCashInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getCashInMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Обновляет или формирует приходный ордер через `getCashInTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CashInDto`.
     */
    public function getCashInTemplate(
        
    ): CashInDto;
    /**
     * Обновляет или формирует приходный ордер через `updateCashIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CashInDto`.
     */
    public function updateCashIn(
        string $id,
        CashInDto $cashIn,
        ?string $expand = null
    ): CashInDto;
    /**
     * Обновляет или формирует приходный ордер через `updateCashInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateCashInMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет или формирует приходный ордер через `updateCashInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashin/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateCashInMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
}
