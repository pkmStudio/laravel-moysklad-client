<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashIns;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashIns\Contracts\RetailDrawerCashInsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashIns\DTOs\RetailDrawerCashInDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashIns\DTOs\RetailDrawerCashInListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class RetailDrawerCashInsApi extends AbstractDocumentsApi implements RetailDrawerCashInsApiInterface
{

    /**
     * Добавляет файлы для внесение денег в кассу через `addRetailDrawerCashInFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addRetailDrawerCashInFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailDrawerCashIn->endpoint()."/${id}".'/files', $files, [], FileDto::class);
    }
    /**
     * Создает внесение денег в кассу через `createRetailDrawerCashIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDrawerCashInDto`.
     */
    public function createRetailDrawerCashIn(
        RetailDrawerCashInDto $retailDrawerCashIn,
        ?string $expand = null
    ): RetailDrawerCashInDto {
        return $this->postDto(EntityType::RetailDrawerCashIn->endpoint(), $retailDrawerCashIn, compact('expand'), RetailDrawerCashInDto::class);
    }
    /**
     * Создает внесение денег в кассу пачкой через `createRetailDrawerCashInBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<RetailDrawerCashInDto>
     */
    public function createRetailDrawerCashInBatch(
        MoySkladDtoCollection $retailDrawerCashIns,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailDrawerCashIn->endpoint().'/batch', $retailDrawerCashIns, compact('expand'), RetailDrawerCashInDto::class);
    }
    /**
     * Создает дополнительное поле metadata для внесение денег в кассу через `createRetailDrawerCashInMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createRetailDrawerCashInMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::RetailDrawerCashIn->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает статус metadata для внесение денег в кассу через `createRetailDrawerCashInMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createRetailDrawerCashInMetadataState(
        StateDto $state
    ): StateDto {
        return $this->postDto(EntityType::RetailDrawerCashIn->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
    /**
     * Создает статусы metadata для внесение денег в кассу пачкой через `createRetailDrawerCashInMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createRetailDrawerCashInMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailDrawerCashIn->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
    /**
     * Удаляет внесение денег в кассу через `deleteRetailDrawerCashIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailDrawerCashIn(
        string $id
    ): void {
        $this->deleteVoid(EntityType::RetailDrawerCashIn->endpoint()."/${id}", []);
    }
    /**
     * Удаляет внесение денег в кассу пачкой через `deleteRetailDrawerCashInBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteRetailDrawerCashInBatch(
        MoySkladDtoCollection $retailDrawerCashIns
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailDrawerCashIn->endpoint().'/delete', $retailDrawerCashIns, [], DeleteResultDto::class);
    }
    /**
     * Удаляет внесение денег в кассу через `deleteRetailDrawerCashInFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailDrawerCashInFile(
        string $id,
        string $fileId
    ): void {
        $this->deleteVoid(EntityType::RetailDrawerCashIn->endpoint()."/${id}".'/files'."/${fileId}", []);
    }
    /**
     * Удаляет дополнительное поле metadata для внесение денег в кассу через `deleteRetailDrawerCashInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailDrawerCashInMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::RetailDrawerCashIn->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для внесение денег в кассу через `deleteRetailDrawerCashInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailDrawerCashInMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::RetailDrawerCashIn->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Получает внесение денег в кассу через `getRetailDrawerCashInById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDrawerCashInDto`.
     */
    public function getRetailDrawerCashInById(
        string $id,
        ?string $expand = null
    ): RetailDrawerCashInDto {
        return $this->getDto(EntityType::RetailDrawerCashIn->endpoint()."/${id}", compact('expand'), RetailDrawerCashInDto::class);
    }
    /**
     * Получает внесение денег в кассу через `getRetailDrawerCashInFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getRetailDrawerCashInFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto {
        return $this->getDto(EntityType::RetailDrawerCashIn->endpoint()."/${id}".'/files', compact('limit', 'offset'), FileListDto::class);
    }
    /**
     * Получает внесение денег в кассу через `getRetailDrawerCashInList`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDrawerCashInListDto`.
     */
    public function getRetailDrawerCashInList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): RetailDrawerCashInListDto {
        return $this->getDto(EntityType::RetailDrawerCashIn->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), RetailDrawerCashInListDto::class);
    }
    /**
     * Получает внесение денег в кассу через `getRetailDrawerCashInMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getRetailDrawerCashInMetadata(
        ?string $expand = null
    ): MetadataDto {
        return $this->getDto(EntityType::RetailDrawerCashIn->endpoint().'/metadata', compact('expand'), MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для внесение денег в кассу через `getRetailDrawerCashInMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getRetailDrawerCashInMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::RetailDrawerCashIn->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для внесение денег в кассу через `getRetailDrawerCashInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getRetailDrawerCashInMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::RetailDrawerCashIn->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для внесение денег в кассу через `getRetailDrawerCashInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getRetailDrawerCashInMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::RetailDrawerCashIn->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает шаблон для внесение денег в кассу через `getRetailDrawerCashInTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDrawerCashInDto`.
     */
    public function getRetailDrawerCashInTemplate(
        
    ): RetailDrawerCashInDto {
        return $this->putDto(EntityType::RetailDrawerCashIn->endpoint().'/new', null, [], RetailDrawerCashInDto::class);
    }
    /**
     * Обновляет внесение денег в кассу через `updateRetailDrawerCashIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDrawerCashInDto`.
     */
    public function updateRetailDrawerCashIn(
        string $id,
        RetailDrawerCashInDto $retailDrawerCashIn,
        ?string $expand = null
    ): RetailDrawerCashInDto {
        return $this->putDto(EntityType::RetailDrawerCashIn->endpoint()."/${id}", $retailDrawerCashIn, compact('expand'), RetailDrawerCashInDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для внесение денег в кассу через `updateRetailDrawerCashInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateRetailDrawerCashInMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::RetailDrawerCashIn->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для внесение денег в кассу через `updateRetailDrawerCashInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashin/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateRetailDrawerCashInMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::RetailDrawerCashIn->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
}
