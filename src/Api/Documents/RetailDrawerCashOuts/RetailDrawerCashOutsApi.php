<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts;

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
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts\Contracts\RetailDrawerCashOutsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts\DTOs\RetailDrawerCashOutDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts\DTOs\RetailDrawerCashOutListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class RetailDrawerCashOutsApi extends AbstractDocumentsApi implements RetailDrawerCashOutsApiInterface
{

    /**
     * Добавляет файлы для выплату денег из кассы через `addRetailDrawerCashOutFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addRetailDrawerCashOutFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailDrawerCashOut->endpoint()."/${id}".'/files', $files, [], FileDto::class);
    }
    /**
     * Создает выплату денег из кассы через `createRetailDrawerCashOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDrawerCashOutDto`.
     */
    public function createRetailDrawerCashOut(
        RetailDrawerCashOutDto $retailDrawerCashOut,
        ?string $expand = null
    ): RetailDrawerCashOutDto {
        return $this->postDto(EntityType::RetailDrawerCashOut->endpoint(), $retailDrawerCashOut, compact('expand'), RetailDrawerCashOutDto::class);
    }
    /**
     * Создает выплату денег из кассы пачкой через `createRetailDrawerCashOutBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<RetailDrawerCashOutDto>
     */
    public function createRetailDrawerCashOutBatch(
        MoySkladDtoCollection $retailDrawerCashOuts,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailDrawerCashOut->endpoint().'/batch', $retailDrawerCashOuts, compact('expand'), RetailDrawerCashOutDto::class);
    }
    /**
     * Создает дополнительное поле metadata для выплату денег из кассы через `createRetailDrawerCashOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createRetailDrawerCashOutMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::RetailDrawerCashOut->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает статус metadata для выплату денег из кассы через `createRetailDrawerCashOutMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createRetailDrawerCashOutMetadataState(
        StateDto $state
    ): StateDto {
        return $this->postDto(EntityType::RetailDrawerCashOut->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
    /**
     * Создает статусы metadata для выплату денег из кассы пачкой через `createRetailDrawerCashOutMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createRetailDrawerCashOutMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailDrawerCashOut->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
    /**
     * Удаляет выплату денег из кассы через `deleteRetailDrawerCashOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailDrawerCashOut(
        string $id
    ): void {
        $this->deleteVoid(EntityType::RetailDrawerCashOut->endpoint()."/${id}", []);
    }
    /**
     * Удаляет выплату денег из кассы пачкой через `deleteRetailDrawerCashOutBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteRetailDrawerCashOutBatch(
        MoySkladDtoCollection $retailDrawerCashOuts
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::RetailDrawerCashOut->endpoint().'/delete', $retailDrawerCashOuts, [], DeleteResultDto::class);
    }
    /**
     * Удаляет выплату денег из кассы через `deleteRetailDrawerCashOutFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailDrawerCashOutFile(
        string $id,
        string $fileId
    ): void {
        $this->deleteVoid(EntityType::RetailDrawerCashOut->endpoint()."/${id}".'/files'."/${fileId}", []);
    }
    /**
     * Удаляет дополнительное поле metadata для выплату денег из кассы через `deleteRetailDrawerCashOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailDrawerCashOutMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::RetailDrawerCashOut->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для выплату денег из кассы через `deleteRetailDrawerCashOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteRetailDrawerCashOutMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::RetailDrawerCashOut->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Получает выплату денег из кассы через `getRetailDrawerCashOutById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDrawerCashOutDto`.
     */
    public function getRetailDrawerCashOutById(
        string $id,
        ?string $expand = null
    ): RetailDrawerCashOutDto {
        return $this->getDto(EntityType::RetailDrawerCashOut->endpoint()."/${id}", compact('expand'), RetailDrawerCashOutDto::class);
    }
    /**
     * Получает выплату денег из кассы через `getRetailDrawerCashOutFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function getRetailDrawerCashOutFile(
        string $id,
        string $fileId
    ): FileDto {
        return $this->getDto(EntityType::RetailDrawerCashOut->endpoint()."/${id}".'/files'."/${fileId}", [], FileDto::class);
    }
    /**
     * Получает выплату денег из кассы через `getRetailDrawerCashOutFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getRetailDrawerCashOutFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto {
        return $this->getDto(EntityType::RetailDrawerCashOut->endpoint()."/${id}".'/files', compact('limit', 'offset'), FileListDto::class);
    }
    /**
     * Получает выплату денег из кассы через `getRetailDrawerCashOutList`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDrawerCashOutListDto`.
     */
    public function getRetailDrawerCashOutList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): RetailDrawerCashOutListDto {
        return $this->getDto(EntityType::RetailDrawerCashOut->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), RetailDrawerCashOutListDto::class);
    }
    /**
     * Получает выплату денег из кассы через `getRetailDrawerCashOutMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getRetailDrawerCashOutMetadata(
        ?string $expand = null
    ): MetadataDto {
        return $this->getDto(EntityType::RetailDrawerCashOut->endpoint().'/metadata', compact('expand'), MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для выплату денег из кассы через `getRetailDrawerCashOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getRetailDrawerCashOutMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::RetailDrawerCashOut->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для выплату денег из кассы через `getRetailDrawerCashOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getRetailDrawerCashOutMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::RetailDrawerCashOut->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для выплату денег из кассы через `getRetailDrawerCashOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getRetailDrawerCashOutMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::RetailDrawerCashOut->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает шаблон для выплату денег из кассы через `getRetailDrawerCashOutTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDrawerCashOutDto`.
     */
    public function getRetailDrawerCashOutTemplate(
        
    ): RetailDrawerCashOutDto {
        return $this->putDto(EntityType::RetailDrawerCashOut->endpoint().'/new', null, [], RetailDrawerCashOutDto::class);
    }
    /**
     * Обновляет выплату денег из кассы через `updateRetailDrawerCashOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDrawerCashOutDto`.
     */
    public function updateRetailDrawerCashOut(
        string $id,
        RetailDrawerCashOutDto $retailDrawerCashOut,
        ?string $expand = null
    ): RetailDrawerCashOutDto {
        return $this->putDto(EntityType::RetailDrawerCashOut->endpoint()."/${id}", $retailDrawerCashOut, compact('expand'), RetailDrawerCashOutDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для выплату денег из кассы через `updateRetailDrawerCashOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateRetailDrawerCashOutMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::RetailDrawerCashOut->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для выплату денег из кассы через `updateRetailDrawerCashOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateRetailDrawerCashOutMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::RetailDrawerCashOut->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
}
