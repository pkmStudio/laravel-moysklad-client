<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailShifts\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Documents\RetailShifts\DTOs\RetailShiftDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailShifts\DTOs\RetailShiftListDto;

interface RetailShiftsApiInterface extends MoySkladApiInterface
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
    ): RetailShiftDto;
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
    ): MoySkladDtoCollection;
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
    ): AttributeMetaInfoDto;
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
    ): void;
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
    ): MoySkladDtoCollection;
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
    ): void;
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
    ): RetailShiftDto;
    /**
     * Получает розничную смену через `getRetailShiftMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/retailshift/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getRetailShiftMetadata(
        
    ): MetadataDto;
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
    ): AttributeMetaInfoListDto;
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
    ): AttributeMetaInfoDto;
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
    ): RetailShiftListDto;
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
    ): RetailShiftDto;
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
    ): AttributeMetaInfoDto;
}
