<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Processings\Contracts;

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
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingDto;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingListDto;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingMaterialDto;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingMaterialListDto;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingProductDto;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingProductListDto;

interface ProcessingsApiInterface extends MoySkladApiInterface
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
    ): MoySkladDtoCollection;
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
    ): ProcessingDto;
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
    ): MoySkladDtoCollection;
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
    ): ProcessingMaterialDto;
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
    ): AttributeMetaInfoDto;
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
    ): StateDto;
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
    ): MoySkladDtoCollection;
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
    ): ProcessingProductDto;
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
    ): void;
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
    ): MoySkladDtoCollection;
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
    ): void;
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
    ): void;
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
    ): MoySkladDtoCollection;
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
    ): void;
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
    ): void;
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
    ): void;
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
    ): MoySkladDtoCollection;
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
    ): ProcessingDto;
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
    ): FileDto;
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
    ): FileListDto;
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
    ): ProcessingMaterialDto;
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
    ): ProcessingMaterialListDto;
    /**
     * Получает техоперацию через `getProcessingMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getProcessingMetadata(
        
    ): MetadataDto;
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
    ): AttributeMetaInfoListDto;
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
    ): AttributeMetaInfoDto;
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
    ): StateDto;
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
    ): ProcessingProductDto;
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
    ): ProcessingProductListDto;
    /**
     * Получает шаблон для техоперацию через `getProcessingTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/processing/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingDto`.
     */
    public function getProcessingTemplate(
        
    ): ProcessingDto;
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
    ): ProcessingListDto;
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
    ): ProcessingDto;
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
    ): ProcessingMaterialDto;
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
    ): AttributeMetaInfoDto;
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
    ): StateDto;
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
    ): ProcessingProductDto;
}
