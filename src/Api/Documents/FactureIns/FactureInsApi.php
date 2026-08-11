<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\FactureIns;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\FactureIns\Contracts\FactureInsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\FactureIns\DTOs\FactureInDto;
use PkmStudio\MoySkladClient\Api\Documents\FactureIns\DTOs\FactureInListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class FactureInsApi extends AbstractDocumentsApi implements FactureInsApiInterface
{

    /**
     * Создает полученный счет-фактуру через `createFactureIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureInDto`.
     */
    public function createFactureIn(
        FactureInDto $factureIn,
        ?string $expand = null
    ): FactureInDto {
        return $this->postDto(EntityType::FactureIn->endpoint(), $factureIn, compact('expand'), FactureInDto::class);
    }
    /**
     * Создает дополнительное поле metadata для полученный счет-фактуру через `createFactureInMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createFactureInMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::FactureIn->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает статус metadata для полученный счет-фактуру через `createFactureInMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createFactureInMetadataState(
        StateDto $state
    ): StateDto {
        return $this->postDto(EntityType::FactureIn->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
    /**
     * Создает статусы metadata для полученный счет-фактуру пачкой через `createFactureInMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createFactureInMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::FactureIn->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
    /**
     * Создает полученный счет-фактуру пачкой через `createFactureInsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<FactureInDto>
     */
    public function createFactureInsBatch(
        MoySkladDtoCollection $factureIns,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::FactureIn->endpoint().'/batch', $factureIns, compact('expand'), FactureInDto::class);
    }
    /**
     * Удаляет полученный счет-фактуру через `deleteFactureIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteFactureIn(
        string $id
    ): void {
        $this->deleteVoid(EntityType::FactureIn->endpoint()."/${id}", []);
    }
    /**
     * Удаляет дополнительное поле metadata для полученный счет-фактуру через `deleteFactureInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteFactureInMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::FactureIn->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для полученный счет-фактуру через `deleteFactureInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteFactureInMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::FactureIn->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Удаляет полученный счет-фактуру пачкой через `deleteFactureInsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteFactureInsBatch(
        MoySkladDtoCollection $factureIns
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::FactureIn->endpoint().'/delete', $factureIns, [], DeleteResultDto::class);
    }
    /**
     * Получает полученный счет-фактуру через `getFactureInById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureInDto`.
     */
    public function getFactureInById(
        string $id,
        ?string $expand = null
    ): FactureInDto {
        return $this->getDto(EntityType::FactureIn->endpoint()."/${id}", compact('expand'), FactureInDto::class);
    }
    /**
     * Получает полученный счет-фактуру через `getFactureInMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getFactureInMetadata(
        ?string $expand = null
    ): MetadataDto {
        return $this->getDto(EntityType::FactureIn->endpoint().'/metadata', compact('expand'), MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для полученный счет-фактуру через `getFactureInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getFactureInMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::FactureIn->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает список дополнительных полей metadata для полученный счет-фактуру через `getFactureInMetadataAttributes`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getFactureInMetadataAttributes(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::FactureIn->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает статус metadata для полученный счет-фактуру через `getFactureInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getFactureInMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::FactureIn->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает шаблон для полученный счет-фактуру через `getFactureInTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureInDto`.
     */
    public function getFactureInTemplate(
        
    ): FactureInDto {
        return $this->putDto(EntityType::FactureIn->endpoint().'/new', null, [], FactureInDto::class);
    }
    /**
     * Получает полученный счет-фактуру через `getFactureIns`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureInListDto`.
     */
    public function getFactureIns(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): FactureInListDto {
        return $this->getDto(EntityType::FactureIn->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), FactureInListDto::class);
    }
    /**
     * Обновляет полученный счет-фактуру через `updateFactureIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureInDto`.
     */
    public function updateFactureIn(
        string $id,
        FactureInDto $factureIn,
        ?string $expand = null
    ): FactureInDto {
        return $this->putDto(EntityType::FactureIn->endpoint()."/${id}", $factureIn, compact('expand'), FactureInDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для полученный счет-фактуру через `updateFactureInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateFactureInMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::FactureIn->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для полученный счет-фактуру через `updateFactureInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateFactureInMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::FactureIn->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
}
