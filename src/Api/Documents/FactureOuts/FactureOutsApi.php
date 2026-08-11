<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\FactureOuts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\FactureOuts\Contracts\FactureOutsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\FactureOuts\DTOs\FactureOutDto;
use PkmStudio\MoySkladClient\Api\Documents\FactureOuts\DTOs\FactureOutListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class FactureOutsApi extends AbstractDocumentsApi implements FactureOutsApiInterface
{

    /**
     * Создает выданный счет-фактуру через `createFactureOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureOutDto`.
     */
    public function createFactureOut(
        FactureOutDto $factureOut,
        ?string $expand = null
    ): FactureOutDto {
        return $this->postDto(EntityType::FactureOut->endpoint(), $factureOut, compact('expand'), FactureOutDto::class);
    }
    /**
     * Создает дополнительное поле metadata для выданный счет-фактуру через `createFactureOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createFactureOutMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::FactureOut->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает статус metadata для выданный счет-фактуру через `createFactureOutMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createFactureOutMetadataState(
        StateDto $state
    ): StateDto {
        return $this->postDto(EntityType::FactureOut->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
    /**
     * Создает статусы metadata для выданный счет-фактуру пачкой через `createFactureOutMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createFactureOutMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::FactureOut->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
    /**
     * Создает выданный счет-фактуру пачкой через `createFactureOutsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<FactureOutDto>
     */
    public function createFactureOutsBatch(
        MoySkladDtoCollection $factureOuts,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::FactureOut->endpoint().'/batch', $factureOuts, compact('expand'), FactureOutDto::class);
    }
    /**
     * Удаляет выданный счет-фактуру через `deleteFactureOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteFactureOut(
        string $id
    ): void {
        $this->deleteVoid(EntityType::FactureOut->endpoint()."/${id}", []);
    }
    /**
     * Удаляет дополнительное поле metadata для выданный счет-фактуру через `deleteFactureOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteFactureOutMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::FactureOut->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для выданный счет-фактуру через `deleteFactureOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteFactureOutMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::FactureOut->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Удаляет выданный счет-фактуру пачкой через `deleteFactureOutsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteFactureOutsBatch(
        MoySkladDtoCollection $factureOuts
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::FactureOut->endpoint().'/delete', $factureOuts, [], DeleteResultDto::class);
    }
    /**
     * Получает выданный счет-фактуру через `getFactureOutById`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureOutDto`.
     */
    public function getFactureOutById(
        string $id,
        ?string $expand = null
    ): FactureOutDto {
        return $this->getDto(EntityType::FactureOut->endpoint()."/${id}", compact('expand'), FactureOutDto::class);
    }
    /**
     * Получает выданный счет-фактуру через `getFactureOutMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getFactureOutMetadata(
        ?string $expand = null
    ): MetadataDto {
        return $this->getDto(EntityType::FactureOut->endpoint().'/metadata', compact('expand'), MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для выданный счет-фактуру через `getFactureOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getFactureOutMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::FactureOut->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает список дополнительных полей metadata для выданный счет-фактуру через `getFactureOutMetadataAttributes`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getFactureOutMetadataAttributes(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::FactureOut->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает статус metadata для выданный счет-фактуру через `getFactureOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getFactureOutMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::FactureOut->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает шаблон для выданный счет-фактуру через `getFactureOutTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureOutDto`.
     */
    public function getFactureOutTemplate(
        
    ): FactureOutDto {
        return $this->putDto(EntityType::FactureOut->endpoint().'/new', null, [], FactureOutDto::class);
    }
    /**
     * Получает выданный счет-фактуру через `getFactureOuts`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureOutListDto`.
     */
    public function getFactureOuts(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): FactureOutListDto {
        return $this->getDto(EntityType::FactureOut->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), FactureOutListDto::class);
    }
    /**
     * Обновляет выданный счет-фактуру через `updateFactureOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureOutDto`.
     */
    public function updateFactureOut(
        string $id,
        FactureOutDto $factureOut,
        ?string $expand = null
    ): FactureOutDto {
        return $this->putDto(EntityType::FactureOut->endpoint()."/${id}", $factureOut, compact('expand'), FactureOutDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для выданный счет-фактуру через `updateFactureOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateFactureOutMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::FactureOut->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для выданный счет-фактуру через `updateFactureOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/factureout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateFactureOutMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::FactureOut->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
}
