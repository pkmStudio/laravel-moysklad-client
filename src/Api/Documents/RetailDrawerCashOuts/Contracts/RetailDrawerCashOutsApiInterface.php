<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts\DTOs\RetailDrawerCashOutDto;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts\DTOs\RetailDrawerCashOutListDto;

interface RetailDrawerCashOutsApiInterface extends MoySkladApiInterface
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
    ): MoySkladDtoCollection;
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
    ): RetailDrawerCashOutDto;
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
    ): MoySkladDtoCollection;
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
    ): AttributeMetaInfoDto;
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
    ): StateDto;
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
    ): MoySkladDtoCollection;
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
    ): void;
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
    ): MoySkladDtoCollection;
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
    ): void;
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
    ): void;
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
    ): void;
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
    ): RetailDrawerCashOutDto;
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
    ): FileDto;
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
    ): FileListDto;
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
    ): RetailDrawerCashOutListDto;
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
    ): MetadataDto;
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
    ): AttributeMetaInfoListDto;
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
    ): AttributeMetaInfoDto;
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
    ): StateDto;
    /**
     * Получает шаблон для выплату денег из кассы через `getRetailDrawerCashOutTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/retaildrawercashout/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `RetailDrawerCashOutDto`.
     */
    public function getRetailDrawerCashOutTemplate(
        
    ): RetailDrawerCashOutDto;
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
    ): RetailDrawerCashOutDto;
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
    ): AttributeMetaInfoDto;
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
    ): StateDto;
}
