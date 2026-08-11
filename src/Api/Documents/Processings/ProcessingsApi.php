<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Processings;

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
use PkmStudio\MoySkladClient\Api\Documents\Processings\Contracts\ProcessingsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingDto;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingListDto;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingMaterialDto;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingMaterialListDto;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingProductDto;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingProductListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class ProcessingsApi extends AbstractDocumentsApi implements ProcessingsApiInterface
{

    /**
     * Добавляет файлы для техоперацию через `addProcessingFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addProcessingFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Processing->endpoint()."/${id}".'/files', $files, [], FileDto::class);
    }
    /**
     * Создает техоперацию через `createProcessing`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingDto`.
     */
    public function createProcessing(
        ProcessingDto $processing,
        ?string $expand = null
    ): ProcessingDto {
        return $this->postDto(EntityType::Processing->endpoint(), $processing, compact('expand'), ProcessingDto::class);
    }
    /**
     * Создает техоперацию пачкой через `createProcessingBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<ProcessingDto>
     */
    public function createProcessingBatch(
        MoySkladDtoCollection $processings,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Processing->endpoint().'/batch', $processings, compact('expand'), ProcessingDto::class);
    }
    /**
     * Создает строки документа для техоперацию через `createProcessingMaterials`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/materials` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingMaterialDto`.
     */
    public function createProcessingMaterials(
        string $id,
        ProcessingMaterialDto $processingMaterial,
        ?string $expand = null
    ): ProcessingMaterialDto {
        return $this->postDto(EntityType::Processing->endpoint()."/${id}".'/materials', $processingMaterial, compact('expand'), ProcessingMaterialDto::class);
    }
    /**
     * Создает дополнительное поле metadata для техоперацию через `createProcessingMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createProcessingMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::Processing->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает статус metadata для техоперацию через `createProcessingMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createProcessingMetadataState(
        StateDto $state
    ): StateDto {
        return $this->postDto(EntityType::Processing->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
    /**
     * Создает статусы metadata для техоперацию пачкой через `createProcessingMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createProcessingMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Processing->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
    /**
     * Создает строки документа для техоперацию через `createProcessingProducts`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/products` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingProductDto`.
     */
    public function createProcessingProducts(
        string $id,
        ProcessingProductDto $processingProduct,
        ?string $expand = null
    ): ProcessingProductDto {
        return $this->postDto(EntityType::Processing->endpoint()."/${id}".'/products', $processingProduct, compact('expand'), ProcessingProductDto::class);
    }
    /**
     * Удаляет техоперацию через `deleteProcessing`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteProcessing(
        string $id
    ): void {
        $this->deleteVoid(EntityType::Processing->endpoint()."/${id}", []);
    }
    /**
     * Удаляет техоперацию пачкой через `deleteProcessingBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingBatch(
        MoySkladDtoCollection $processings
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Processing->endpoint().'/delete', $processings, [], DeleteResultDto::class);
    }
    /**
     * Удаляет техоперацию через `deleteProcessingFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteProcessingFile(
        string $id,
        string $fileId
    ): void {
        $this->deleteVoid(EntityType::Processing->endpoint()."/${id}".'/files'."/${fileId}", []);
    }
    /**
     * Удаляет строки документа для техоперацию через `deleteProcessingMaterial`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/materials/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteProcessingMaterial(
        string $id,
        string $positionId
    ): void {
        $this->deleteVoid(EntityType::Processing->endpoint()."/${id}".'/materials'."/${positionId}", []);
    }
    /**
     * Удаляет строки документа для техоперацию пачкой через `deleteProcessingMaterialsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/materials/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingMaterialsBatch(
        string $id,
        MoySkladDtoCollection $processingMaterials
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Processing->endpoint()."/${id}".'/materials'.'/delete', $processingMaterials, [], DeleteResultDto::class);
    }
    /**
     * Удаляет дополнительное поле metadata для техоперацию через `deleteProcessingMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteProcessingMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::Processing->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для техоперацию через `deleteProcessingMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteProcessingMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::Processing->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Удаляет строки документа для техоперацию через `deleteProcessingProduct`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/products/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteProcessingProduct(
        string $id,
        string $positionId
    ): void {
        $this->deleteVoid(EntityType::Processing->endpoint()."/${id}".'/products'."/${positionId}", []);
    }
    /**
     * Удаляет строки документа для техоперацию пачкой через `deleteProcessingProductsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/products/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingProductsBatch(
        string $id,
        MoySkladDtoCollection $processingProducts
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Processing->endpoint()."/${id}".'/products'.'/delete', $processingProducts, [], DeleteResultDto::class);
    }
    /**
     * Получает техоперацию через `getProcessingById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingDto`.
     */
    public function getProcessingById(
        string $id,
        ?string $expand = null
    ): ProcessingDto {
        return $this->getDto(EntityType::Processing->endpoint()."/${id}", compact('expand'), ProcessingDto::class);
    }
    /**
     * Получает техоперацию через `getProcessingFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function getProcessingFile(
        string $id,
        string $fileId
    ): FileDto {
        return $this->getDto(EntityType::Processing->endpoint()."/${id}".'/files'."/${fileId}", [], FileDto::class);
    }
    /**
     * Получает техоперацию через `getProcessingFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getProcessingFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto {
        return $this->getDto(EntityType::Processing->endpoint()."/${id}".'/files', compact('limit', 'offset'), FileListDto::class);
    }
    /**
     * Получает техоперацию через `getProcessingMaterialById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/materials/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingMaterialDto`.
     */
    public function getProcessingMaterialById(
        string $id,
        string $positionId,
        ?string $expand = null
    ): ProcessingMaterialDto {
        return $this->getDto(EntityType::Processing->endpoint()."/${id}".'/materials'."/${positionId}", compact('expand'), ProcessingMaterialDto::class);
    }
    /**
     * Получает строки документа для техоперацию через `getProcessingMaterials`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/materials` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingMaterialListDto`.
     */
    public function getProcessingMaterials(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null
    ): ProcessingMaterialListDto {
        return $this->getDto(EntityType::Processing->endpoint()."/${id}".'/materials', compact('limit', 'offset', 'expand'), ProcessingMaterialListDto::class);
    }
    /**
     * Получает техоперацию через `getProcessingMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getProcessingMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::Processing->endpoint().'/metadata', [], MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для техоперацию через `getProcessingMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getProcessingMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::Processing->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для техоперацию через `getProcessingMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getProcessingMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::Processing->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для техоперацию через `getProcessingMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getProcessingMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::Processing->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает техоперацию через `getProcessingProductById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/products/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingProductDto`.
     */
    public function getProcessingProductById(
        string $id,
        string $positionId,
        ?string $expand = null
    ): ProcessingProductDto {
        return $this->getDto(EntityType::Processing->endpoint()."/${id}".'/products'."/${positionId}", compact('expand'), ProcessingProductDto::class);
    }
    /**
     * Получает строки документа для техоперацию через `getProcessingProducts`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/products` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingProductListDto`.
     */
    public function getProcessingProducts(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null
    ): ProcessingProductListDto {
        return $this->getDto(EntityType::Processing->endpoint()."/${id}".'/products', compact('limit', 'offset', 'expand'), ProcessingProductListDto::class);
    }
    /**
     * Получает шаблон для техоперацию через `getProcessingTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingDto`.
     */
    public function getProcessingTemplate(
        
    ): ProcessingDto {
        return $this->putDto(EntityType::Processing->endpoint().'/new', null, [], ProcessingDto::class);
    }
    /**
     * Получает техоперацию через `getProcessings`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingListDto`.
     */
    public function getProcessings(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): ProcessingListDto {
        return $this->getDto(EntityType::Processing->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), ProcessingListDto::class);
    }
    /**
     * Обновляет техоперацию через `updateProcessing`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingDto`.
     */
    public function updateProcessing(
        string $id,
        ProcessingDto $processing,
        ?string $expand = null
    ): ProcessingDto {
        return $this->putDto(EntityType::Processing->endpoint()."/${id}", $processing, compact('expand'), ProcessingDto::class);
    }
    /**
     * Обновляет строки документа для техоперацию через `updateProcessingMaterial`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/materials/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingMaterialDto`.
     */
    public function updateProcessingMaterial(
        string $id,
        string $positionId,
        ProcessingMaterialDto $processingMaterial,
        ?string $expand = null
    ): ProcessingMaterialDto {
        return $this->putDto(EntityType::Processing->endpoint()."/${id}".'/materials'."/${positionId}", $processingMaterial, compact('expand'), ProcessingMaterialDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для техоперацию через `updateProcessingMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateProcessingMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::Processing->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для техоперацию через `updateProcessingMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateProcessingMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::Processing->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
    /**
     * Обновляет строки документа для техоперацию через `updateProcessingProduct`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/{id}/products/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingProductDto`.
     */
    public function updateProcessingProduct(
        string $id,
        string $positionId,
        ProcessingProductDto $processingProduct,
        ?string $expand = null
    ): ProcessingProductDto {
        return $this->putDto(EntityType::Processing->endpoint()."/${id}".'/products'."/${positionId}", $processingProduct, compact('expand'), ProcessingProductDto::class);
    }
}
