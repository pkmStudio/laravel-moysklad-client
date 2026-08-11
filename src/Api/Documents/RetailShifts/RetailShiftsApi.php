<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailShifts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailShifts\Contracts\RetailShiftsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\RetailShifts\DTOs\RetailShiftDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailShifts\DTOs\RetailShiftListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class RetailShiftsApi extends AbstractDocumentsApi implements RetailShiftsApiInterface
{

    /**
     * Создает розничную смену через `createRetailShift`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailShiftDto`.
     */
    public function createRetailShift(
        RetailShiftDto $retailShift,
        ?string $expand = null
    ): RetailShiftDto {
        return $this->postDto(EntityType::RetailShift->endpoint(), $retailShift, compact('expand'), RetailShiftDto::class);
    }
    /**
     * Создает розничную смену пачкой через `createRetailShiftBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<RetailShiftDto>
     */
    public function createRetailShiftBatch(
        MoySkladDtoCollection $retailShifts,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailShift->endpoint().'/batch', $retailShifts, compact('expand'), RetailShiftDto::class);
    }
    /**
     * Создает дополнительное поле metadata для розничную смену через `createRetailShiftMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createRetailShiftMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::RetailShift->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Удаляет розничную смену через `deleteRetailShift`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailShift(
        string $id
    ): void {
        $this->deleteVoid(EntityType::RetailShift->endpoint()."/${id}", []);
    }
    /**
     * Удаляет розничную смену пачкой через `deleteRetailShiftBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteRetailShiftBatch(
        MoySkladDtoCollection $retailShifts
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailShift->endpoint().'/delete', $retailShifts, [], DeleteResultDto::class);
    }
    /**
     * Удаляет дополнительное поле metadata для розничную смену через `deleteRetailShiftMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailShiftMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::RetailShift->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Получает розничную смену через `getRetailShiftById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailShiftDto`.
     */
    public function getRetailShiftById(
        string $id,
        ?string $expand = null
    ): RetailShiftDto {
        return $this->getDto(EntityType::RetailShift->endpoint()."/${id}", compact('expand'), RetailShiftDto::class);
    }
    /**
     * Получает розничную смену через `getRetailShiftMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getRetailShiftMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::RetailShift->endpoint().'/metadata', [], MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для розничную смену через `getRetailShiftMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getRetailShiftMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::RetailShift->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для розничную смену через `getRetailShiftMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getRetailShiftMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::RetailShift->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает розничную смену через `getRetailShifts`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailShiftListDto`.
     */
    public function getRetailShifts(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): RetailShiftListDto {
        return $this->getDto(EntityType::RetailShift->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), RetailShiftListDto::class);
    }
    /**
     * Обновляет розничную смену через `updateRetailShift`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailShiftDto`.
     */
    public function updateRetailShift(
        string $id,
        RetailShiftDto $retailShift,
        ?string $expand = null
    ): RetailShiftDto {
        return $this->putDto(EntityType::RetailShift->endpoint()."/${id}", $retailShift, compact('expand'), RetailShiftDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для розничную смену через `updateRetailShiftMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateRetailShiftMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::RetailShift->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
}
