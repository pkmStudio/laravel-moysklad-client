<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InvoiceIns;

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
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\Contracts\InvoiceInsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\DTOs\InvoiceInDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\DTOs\InvoiceInListDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\DTOs\InvoiceInPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\DTOs\InvoiceInPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class InvoiceInsApi extends AbstractDocumentsApi implements InvoiceInsApiInterface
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InvoiceIn->endpoint()."/${id}".'/files', $files, [], FileDto::class);
    }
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
    ): InvoiceInDto {
        return $this->postDto(EntityType::InvoiceIn->endpoint(), $invoiceIn, compact('expand'), InvoiceInDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InvoiceIn->endpoint().'/batch', $invoiceIns, compact('expand'), InvoiceInDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::InvoiceIn->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): InvoiceInPositionDto {
        return $this->postDto(EntityType::InvoiceIn->endpoint()."/${id}".'/positions', $invoiceInPosition, compact('expand'), InvoiceInPositionDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InvoiceIn->endpoint()."/${id}".'/positions'.'/batch', $invoiceInPositions, compact('expand'), InvoiceInPositionDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::InvoiceIn->endpoint()."/${id}", []);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InvoiceIn->endpoint().'/delete', $invoiceIns, [], DeleteResultDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::InvoiceIn->endpoint()."/${id}".'/files'."/${fileId}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::InvoiceIn->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::InvoiceIn->endpoint().'/metadata'.'/states'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::InvoiceIn->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'));
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InvoiceIn->endpoint()."/${id}".'/positions'.'/delete', $invoiceInPositions, [], DeleteResultDto::class);
    }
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
    ): InvoiceInDto {
        return $this->getDto(EntityType::InvoiceIn->endpoint()."/${id}", compact('expand', 'fields'), InvoiceInDto::class);
    }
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
    ): FileDto {
        return $this->getDto(EntityType::InvoiceIn->endpoint()."/${id}".'/files'."/${fileId}", [], FileDto::class);
    }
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
    ): FileListDto {
        return $this->getDto(EntityType::InvoiceIn->endpoint()."/${id}".'/files', compact('limit', 'offset'), FileListDto::class);
    }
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
    ): InvoiceInListDto {
        return $this->getDto(EntityType::InvoiceIn->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), InvoiceInListDto::class);
    }
    /**
     * Получает счет поставщика через `getInvoiceInMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getInvoiceInMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::InvoiceIn->endpoint().'/metadata', [], MetadataDto::class);
    }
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
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::InvoiceIn->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::InvoiceIn->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->getDto(EntityType::InvoiceIn->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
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
    ): InvoiceInPositionDto {
        return $this->getDto(EntityType::InvoiceIn->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand', 'fields'), InvoiceInPositionDto::class);
    }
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
    ): InvoiceInPositionListDto {
        return $this->getDto(EntityType::InvoiceIn->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand', 'fields'), InvoiceInPositionListDto::class);
    }
    /**
     * Получает шаблон для счет поставщика через `getInvoiceInTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoicein/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceInDto`.
     */
    public function getInvoiceInTemplate(
        
    ): InvoiceInDto {
        return $this->putDto(EntityType::InvoiceIn->endpoint().'/new', null, [], InvoiceInDto::class);
    }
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
    ): InvoiceInDto {
        return $this->putDto(EntityType::InvoiceIn->endpoint()."/${id}", $invoiceIn, compact('expand', 'fields'), InvoiceInDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::InvoiceIn->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->putDto(EntityType::InvoiceIn->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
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
    ): InvoiceInPositionDto {
        return $this->putDto(EntityType::InvoiceIn->endpoint()."/${id}".'/positions'."/${positionId}", $invoiceInPosition, compact('expand', 'fields'), InvoiceInPositionDto::class);
    }
}
