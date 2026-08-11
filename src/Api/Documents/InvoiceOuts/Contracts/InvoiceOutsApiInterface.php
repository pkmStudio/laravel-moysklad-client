<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\Contracts;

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
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\DTOs\InvoiceOutDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\DTOs\InvoiceOutListDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\DTOs\InvoiceOutPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\DTOs\InvoiceOutPositionListDto;

interface InvoiceOutsApiInterface extends MoySkladApiInterface
{

    /**
     * Создает или выполняет счет покупателю через `addInvoiceOutFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addInvoiceOutFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection;
    /**
     * Создает или выполняет счет покупателю через `createInvoiceOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceOutDto`.
     */
    public function createInvoiceOut(
        InvoiceOutDto $invoiceOut,
        ?string $expand = null
    ): InvoiceOutDto;
    /**
     * Создает или выполняет счет покупателю через `createInvoiceOutBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<InvoiceOutDto>
     */
    public function createInvoiceOutBatch(
        MoySkladDtoCollection $invoiceOuts,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает или выполняет счет покупателю через `createInvoiceOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createInvoiceOutMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает или выполняет счет покупателю через `createInvoiceOutPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceOutPositionDto`.
     */
    public function createInvoiceOutPositions(
        string $id,
        InvoiceOutPositionDto $invoiceOutPosition,
        ?string $expand = null
    ): InvoiceOutPositionDto;
    /**
     * Создает или выполняет счет покупателю через `createInvoiceOutPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<InvoiceOutPositionDto>
     */
    public function createInvoiceOutPositionsBatch(
        string $id,
        MoySkladDtoCollection $invoiceOutPositions,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Удаляет счет покупателю через `deleteInvoiceOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInvoiceOut(
        string $id
    ): void;
    /**
     * Создает или выполняет счет покупателю через `deleteInvoiceOutBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteInvoiceOutBatch(
        MoySkladDtoCollection $invoiceOuts
    ): MoySkladDtoCollection;
    /**
     * Удаляет счет покупателю через `deleteInvoiceOutFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInvoiceOutFile(
        string $id,
        string $fileId
    ): void;
    /**
     * Удаляет счет покупателю через `deleteInvoiceOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInvoiceOutMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет счет покупателю через `deleteInvoiceOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInvoiceOutMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет счет покупателю через `deleteInvoiceOutPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInvoiceOutPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void;
    /**
     * Создает или выполняет счет покупателю через `deleteInvoiceOutPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteInvoiceOutPositionsBatch(
        string $id,
        MoySkladDtoCollection $invoiceOutPositions
    ): MoySkladDtoCollection;
    /**
     * Получает счет покупателю через `getInvoiceOutById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceOutDto`.
     */
    public function getInvoiceOutById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): InvoiceOutDto;
    /**
     * Получает счет покупателю через `getInvoiceOutFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function getInvoiceOutFile(
        string $id,
        string $fileId
    ): FileDto;
    /**
     * Получает счет покупателю через `getInvoiceOutFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getInvoiceOutFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto;
    /**
     * Получает счет покупателю через `getInvoiceOutList`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceOutListDto`.
     */
    public function getInvoiceOutList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): InvoiceOutListDto;
    /**
     * Получает счет покупателю через `getInvoiceOutMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getInvoiceOutMetadata(
        
    ): MetadataDto;
    /**
     * Получает счет покупателю через `getInvoiceOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getInvoiceOutMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает счет покупателю через `getInvoiceOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getInvoiceOutMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает счет покупателю через `getInvoiceOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getInvoiceOutMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает счет покупателю через `getInvoiceOutPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceOutPositionDto`.
     */
    public function getInvoiceOutPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): InvoiceOutPositionDto;
    /**
     * Получает счет покупателю через `getInvoiceOutPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceOutPositionListDto`.
     */
    public function getInvoiceOutPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): InvoiceOutPositionListDto;
    /**
     * Обновляет или формирует счет покупателю через `getInvoiceOutTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceOutDto`.
     */
    public function getInvoiceOutTemplate(
        
    ): InvoiceOutDto;
    /**
     * Обновляет или формирует счет покупателю через `updateInvoiceOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceOutDto`.
     */
    public function updateInvoiceOut(
        string $id,
        InvoiceOutDto $invoiceOut,
        ?string $expand = null,
        ?string $fields = null
    ): InvoiceOutDto;
    /**
     * Обновляет или формирует счет покупателю через `updateInvoiceOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateInvoiceOutMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет или формирует счет покупателю через `updateInvoiceOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateInvoiceOutMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет или формирует счет покупателю через `updateInvoiceOutPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceOutPositionDto`.
     */
    public function updateInvoiceOutPosition(
        string $id,
        string $positionId,
        InvoiceOutPositionDto $invoiceOutPosition,
        ?string $expand = null,
        ?string $fields = null
    ): InvoiceOutPositionDto;
}
