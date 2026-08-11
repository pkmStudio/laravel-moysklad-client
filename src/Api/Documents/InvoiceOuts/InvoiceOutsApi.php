<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts;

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
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\Contracts\InvoiceOutsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\DTOs\InvoiceOutDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\DTOs\InvoiceOutListDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\DTOs\InvoiceOutPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\DTOs\InvoiceOutPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class InvoiceOutsApi extends AbstractDocumentsApi implements InvoiceOutsApiInterface
{

    /**
     * Добавляет файлы для счет покупателю через `addInvoiceOutFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addInvoiceOutFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InvoiceOut->endpoint()."/${id}".'/files', $files, [], FileDto::class);
    }
    /**
     * Создает счет покупателю через `createInvoiceOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceOutDto`.
     */
    public function createInvoiceOut(
        InvoiceOutDto $invoiceOut,
        ?string $expand = null
    ): InvoiceOutDto {
        return $this->postDto(EntityType::InvoiceOut->endpoint(), $invoiceOut, compact('expand'), InvoiceOutDto::class);
    }
    /**
     * Создает счет покупателю пачкой через `createInvoiceOutBatch`.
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InvoiceOut->endpoint().'/batch', $invoiceOuts, compact('expand'), InvoiceOutDto::class);
    }
    /**
     * Создает дополнительное поле metadata для счет покупателю через `createInvoiceOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createInvoiceOutMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::InvoiceOut->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает строки документа для счет покупателю через `createInvoiceOutPositions`.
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
    ): InvoiceOutPositionDto {
        return $this->postDto(EntityType::InvoiceOut->endpoint()."/${id}".'/positions', $invoiceOutPosition, compact('expand'), InvoiceOutPositionDto::class);
    }
    /**
     * Создает строки документа для счет покупателю пачкой через `createInvoiceOutPositionsBatch`.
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InvoiceOut->endpoint()."/${id}".'/positions'.'/batch', $invoiceOutPositions, compact('expand'), InvoiceOutPositionDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::InvoiceOut->endpoint()."/${id}", []);
    }
    /**
     * Удаляет счет покупателю пачкой через `deleteInvoiceOutBatch`.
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InvoiceOut->endpoint().'/delete', $invoiceOuts, [], DeleteResultDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::InvoiceOut->endpoint()."/${id}".'/files'."/${fileId}", []);
    }
    /**
     * Удаляет дополнительное поле metadata для счет покупателю через `deleteInvoiceOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInvoiceOutMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::InvoiceOut->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для счет покупателю через `deleteInvoiceOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteInvoiceOutMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::InvoiceOut->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Удаляет строки документа для счет покупателю через `deleteInvoiceOutPosition`.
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
    ): void {
        $this->deleteVoid(EntityType::InvoiceOut->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'));
    }
    /**
     * Удаляет строки документа для счет покупателю пачкой через `deleteInvoiceOutPositionsBatch`.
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::InvoiceOut->endpoint()."/${id}".'/positions'.'/delete', $invoiceOutPositions, [], DeleteResultDto::class);
    }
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
    ): InvoiceOutDto {
        return $this->getDto(EntityType::InvoiceOut->endpoint()."/${id}", compact('expand', 'fields'), InvoiceOutDto::class);
    }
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
    ): FileDto {
        return $this->getDto(EntityType::InvoiceOut->endpoint()."/${id}".'/files'."/${fileId}", [], FileDto::class);
    }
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
    ): FileListDto {
        return $this->getDto(EntityType::InvoiceOut->endpoint()."/${id}".'/files', compact('limit', 'offset'), FileListDto::class);
    }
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
    ): InvoiceOutListDto {
        return $this->getDto(EntityType::InvoiceOut->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), InvoiceOutListDto::class);
    }
    /**
     * Получает счет покупателю через `getInvoiceOutMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getInvoiceOutMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::InvoiceOut->endpoint().'/metadata', [], MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для счет покупателю через `getInvoiceOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getInvoiceOutMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::InvoiceOut->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для счет покупателю через `getInvoiceOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getInvoiceOutMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::InvoiceOut->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для счет покупателю через `getInvoiceOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getInvoiceOutMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::InvoiceOut->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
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
    ): InvoiceOutPositionDto {
        return $this->getDto(EntityType::InvoiceOut->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand', 'fields'), InvoiceOutPositionDto::class);
    }
    /**
     * Получает строки документа для счет покупателю через `getInvoiceOutPositions`.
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
    ): InvoiceOutPositionListDto {
        return $this->getDto(EntityType::InvoiceOut->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand', 'fields'), InvoiceOutPositionListDto::class);
    }
    /**
     * Получает шаблон для счет покупателю через `getInvoiceOutTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `InvoiceOutDto`.
     */
    public function getInvoiceOutTemplate(
        
    ): InvoiceOutDto {
        return $this->putDto(EntityType::InvoiceOut->endpoint().'/new', null, [], InvoiceOutDto::class);
    }
    /**
     * Обновляет счет покупателю через `updateInvoiceOut`.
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
    ): InvoiceOutDto {
        return $this->putDto(EntityType::InvoiceOut->endpoint()."/${id}", $invoiceOut, compact('expand', 'fields'), InvoiceOutDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для счет покупателю через `updateInvoiceOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateInvoiceOutMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::InvoiceOut->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для счет покупателю через `updateInvoiceOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/invoiceout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateInvoiceOutMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::InvoiceOut->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
    /**
     * Обновляет строки документа для счет покупателю через `updateInvoiceOutPosition`.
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
    ): InvoiceOutPositionDto {
        return $this->putDto(EntityType::InvoiceOut->endpoint()."/${id}".'/positions'."/${positionId}", $invoiceOutPosition, compact('expand', 'fields'), InvoiceOutPositionDto::class);
    }
}
