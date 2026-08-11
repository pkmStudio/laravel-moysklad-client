<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CashOuts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\CashOuts\Contracts\CashOutsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\CashOuts\DTOs\CashOutDto;
use PkmStudio\MoySkladClient\Api\Documents\CashOuts\DTOs\CashOutListDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class CashOutsApi extends AbstractDocumentsApi implements CashOutsApiInterface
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
    ): CashOutDto {
        return $this->postDto(EntityType::CashOut->endpoint(), $cashOut, compact('expand'), CashOutDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CashOut->endpoint().'/batch', $cashOuts, compact('expand'), CashOutDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::CashOut->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->postDto(EntityType::CashOut->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CashOut->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::CashOut->endpoint()."/${id}", []);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CashOut->endpoint().'/delete', $cashOuts, [], DeleteResultDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::CashOut->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::CashOut->endpoint().'/metadata'.'/states'."/${id}", []);
    }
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
    ): CashOutDto {
        return $this->getDto(EntityType::CashOut->endpoint()."/${id}", compact('expand'), CashOutDto::class);
    }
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
    ): CashOutListDto {
        return $this->getDto(EntityType::CashOut->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), CashOutListDto::class);
    }
    /**
     * Получает расходный ордер через `getCashOutMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getCashOutMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::CashOut->endpoint().'/metadata', [], MetadataDto::class);
    }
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
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::CashOut->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::CashOut->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->getDto(EntityType::CashOut->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает шаблон для расходный ордер через `getCashOutTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/cashout/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CashOutDto`.
     */
    public function getCashOutTemplate(
        
    ): CashOutDto {
        return $this->putDto(EntityType::CashOut->endpoint().'/new', null, [], CashOutDto::class);
    }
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
    ): CashOutDto {
        return $this->putDto(EntityType::CashOut->endpoint()."/${id}", $cashOut, compact('expand'), CashOutDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::CashOut->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->putDto(EntityType::CashOut->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
}
