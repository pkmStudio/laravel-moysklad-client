<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\Contracts;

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
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\DTOs\InvoiceInDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\DTOs\InvoiceInListDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\DTOs\InvoiceInPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\DTOs\InvoiceInPositionListDto;

interface InvoiceInsApiInterface extends MoySkladApiInterface
{

    /**
     * Добавляет файлы для счет поставщика через `addInvoiceInFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addInvoiceInFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection;
    /**
     * Создает счет поставщика через `createInvoiceIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceInDto`.
     */
    public function createInvoiceIn(
        InvoiceInDto $invoiceIn,
        ?string $expand = null
    ): InvoiceInDto;
    /**
     * Создает счет поставщика пачкой через `createInvoiceInBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<InvoiceInDto>
     */
    public function createInvoiceInBatch(
        MoySkladDtoCollection $invoiceIns,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает дополнительное поле metadata для счет поставщика через `createInvoiceInMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createInvoiceInMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает строки документа для счет поставщика через `createInvoiceInPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceInPositionDto`.
     */
    public function createInvoiceInPositions(
        string $id,
        InvoiceInPositionDto $invoiceInPosition,
        ?string $expand = null
    ): InvoiceInPositionDto;
    /**
     * Создает строки документа для счет поставщика пачкой через `createInvoiceInPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<InvoiceInPositionDto>
     */
    public function createInvoiceInPositionsBatch(
        string $id,
        MoySkladDtoCollection $invoiceInPositions,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Удаляет счет поставщика через `deleteInvoiceIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInvoiceIn(
        string $id
    ): void;
    /**
     * Удаляет счет поставщика пачкой через `deleteInvoiceInBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteInvoiceInBatch(
        MoySkladDtoCollection $invoiceIns
    ): MoySkladDtoCollection;
    /**
     * Удаляет счет поставщика через `deleteInvoiceInFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInvoiceInFile(
        string $id,
        string $fileId
    ): void;
    /**
     * Удаляет дополнительное поле metadata для счет поставщика через `deleteInvoiceInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInvoiceInMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет статус metadata для счет поставщика через `deleteInvoiceInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInvoiceInMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет строки документа для счет поставщика через `deleteInvoiceInPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInvoiceInPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void;
    /**
     * Удаляет строки документа для счет поставщика пачкой через `deleteInvoiceInPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteInvoiceInPositionsBatch(
        string $id,
        MoySkladDtoCollection $invoiceInPositions
    ): MoySkladDtoCollection;
    /**
     * Получает счет поставщика через `getInvoiceInById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceInDto`.
     */
    public function getInvoiceInById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): InvoiceInDto;
    /**
     * Получает счет поставщика через `getInvoiceInFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function getInvoiceInFile(
        string $id,
        string $fileId
    ): FileDto;
    /**
     * Получает счет поставщика через `getInvoiceInFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getInvoiceInFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto;
    /**
     * Получает счет поставщика через `getInvoiceInList`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceInListDto`.
     */
    public function getInvoiceInList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): InvoiceInListDto;
    /**
     * Получает счет поставщика через `getInvoiceInMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getInvoiceInMetadata(
        
    ): MetadataDto;
    /**
     * Получает дополнительное поле metadata для счет поставщика через `getInvoiceInMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getInvoiceInMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает дополнительное поле metadata для счет поставщика через `getInvoiceInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getInvoiceInMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает статус metadata для счет поставщика через `getInvoiceInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getInvoiceInMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает счет поставщика через `getInvoiceInPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceInPositionDto`.
     */
    public function getInvoiceInPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): InvoiceInPositionDto;
    /**
     * Получает строки документа для счет поставщика через `getInvoiceInPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceInPositionListDto`.
     */
    public function getInvoiceInPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): InvoiceInPositionListDto;
    /**
     * Получает шаблон для счет поставщика через `getInvoiceInTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceInDto`.
     */
    public function getInvoiceInTemplate(
        
    ): InvoiceInDto;
    /**
     * Обновляет счет поставщика через `updateInvoiceIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceInDto`.
     */
    public function updateInvoiceIn(
        string $id,
        InvoiceInDto $invoiceIn,
        ?string $expand = null,
        ?string $fields = null
    ): InvoiceInDto;
    /**
     * Обновляет дополнительное поле metadata для счет поставщика через `updateInvoiceInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateInvoiceInMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет статус metadata для счет поставщика через `updateInvoiceInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateInvoiceInMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет строки документа для счет поставщика через `updateInvoiceInPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceInPositionDto`.
     */
    public function updateInvoiceInPosition(
        string $id,
        string $positionId,
        InvoiceInPositionDto $invoiceInPosition,
        ?string $expand = null,
        ?string $fields = null
    ): InvoiceInPositionDto;
}
