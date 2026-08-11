<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CashOuts\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\CashOuts\DTOs\CashOutDto;
use PkmStudio\MoySkladClient\Api\Documents\CashOuts\DTOs\CashOutListDto;

interface CashOutsApiInterface extends MoySkladApiInterface
{

    /**
     * Создает расходный ордер через `createCashOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CashOutDto`.
     */
    public function createCashOut(
        CashOutDto $cashOut,
        ?string $expand = null
    ): CashOutDto;
    /**
     * Создает расходный ордер пачкой через `createCashOutBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<CashOutDto>
     */
    public function createCashOutBatch(
        MoySkladDtoCollection $cashOuts,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает дополнительное поле metadata для расходный ордер через `createCashOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createCashOutMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает статус metadata для расходный ордер через `createCashOutMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createCashOutMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает статусы metadata для расходный ордер пачкой через `createCashOutMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createCashOutMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection;
    /**
     * Удаляет расходный ордер через `deleteCashOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCashOut(
        string $id
    ): void;
    /**
     * Удаляет расходный ордер пачкой через `deleteCashOutBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteCashOutBatch(
        MoySkladDtoCollection $cashOuts
    ): MoySkladDtoCollection;
    /**
     * Удаляет дополнительное поле metadata для расходный ордер через `deleteCashOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCashOutMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет статус metadata для расходный ордер через `deleteCashOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCashOutMetadataStateById(
        string $id
    ): void;
    /**
     * Получает расходный ордер через `getCashOutById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CashOutDto`.
     */
    public function getCashOutById(
        string $id,
        ?string $expand = null
    ): CashOutDto;
    /**
     * Получает расходный ордер через `getCashOutList`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CashOutListDto`.
     */
    public function getCashOutList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): CashOutListDto;
    /**
     * Получает расходный ордер через `getCashOutMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getCashOutMetadata(
        
    ): MetadataDto;
    /**
     * Получает дополнительное поле metadata для расходный ордер через `getCashOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getCashOutMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает дополнительное поле metadata для расходный ордер через `getCashOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getCashOutMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает статус metadata для расходный ордер через `getCashOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getCashOutMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает шаблон для расходный ордер через `getCashOutTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CashOutDto`.
     */
    public function getCashOutTemplate(
        
    ): CashOutDto;
    /**
     * Обновляет расходный ордер через `updateCashOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CashOutDto`.
     */
    public function updateCashOut(
        string $id,
        CashOutDto $cashOut,
        ?string $expand = null
    ): CashOutDto;
    /**
     * Обновляет дополнительное поле metadata для расходный ордер через `updateCashOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateCashOutMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет статус metadata для расходный ордер через `updateCashOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateCashOutMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
}
