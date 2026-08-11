<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\Contracts;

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
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderListDto;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderPositionListDto;

interface ProcessingOrdersApiInterface extends MoySkladApiInterface
{

    /**
     * Добавляет файлы для заказ на производство через `addProcessingOrderFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addProcessingOrderFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection;
    /**
     * Создает заказ на производство через `createProcessingOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingOrderDto`.
     */
    public function createProcessingOrder(
        ProcessingOrderDto $processingOrder,
        ?string $expand = null
    ): ProcessingOrderDto;
    /**
     * Создает заказ на производство пачкой через `createProcessingOrderBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<ProcessingOrderDto>
     */
    public function createProcessingOrderBatch(
        MoySkladDtoCollection $processingOrders,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает дополнительное поле metadata для заказ на производство через `createProcessingOrderMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createProcessingOrderMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает статус metadata для заказ на производство через `createProcessingOrderMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createProcessingOrderMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает статусы metadata для заказ на производство пачкой через `createProcessingOrderMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createProcessingOrderMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection;
    /**
     * Создает строки документа для заказ на производство через `createProcessingOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingOrderPositionDto`.
     */
    public function createProcessingOrderPosition(
        string $id,
        ProcessingOrderPositionDto $processingOrderPosition,
        ?string $expand = null
    ): ProcessingOrderPositionDto;
    /**
     * Создает строки документа для заказ на производство через `createProcessingOrderPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<ProcessingOrderPositionDto>
     */
    public function createProcessingOrderPositions(
        string $id,
        MoySkladDtoCollection $processingOrderPositions,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Удаляет заказ на производство через `deleteProcessingOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteProcessingOrder(
        string $id
    ): void;
    /**
     * Удаляет заказ на производство пачкой через `deleteProcessingOrderBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingOrderBatch(
        MoySkladDtoCollection $processingOrders
    ): MoySkladDtoCollection;
    /**
     * Удаляет заказ на производство через `deleteProcessingOrderFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteProcessingOrderFile(
        string $id,
        string $fileId
    ): void;
    /**
     * Удаляет дополнительное поле metadata для заказ на производство через `deleteProcessingOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteProcessingOrderMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет статус metadata для заказ на производство через `deleteProcessingOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteProcessingOrderMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет строки документа для заказ на производство через `deleteProcessingOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteProcessingOrderPosition(
        string $id,
        string $positionId
    ): void;
    /**
     * Удаляет строки документа для заказ на производство пачкой через `deleteProcessingOrderPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingOrderPositionsBatch(
        string $id,
        MoySkladDtoCollection $processingOrderPositions
    ): MoySkladDtoCollection;
    /**
     * Получает заказ на производство через `getProcessingOrderById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingOrderDto`.
     */
    public function getProcessingOrderById(
        string $id,
        ?string $expand = null
    ): ProcessingOrderDto;
    /**
     * Получает заказ на производство через `getProcessingOrderFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function getProcessingOrderFile(
        string $id,
        string $fileId
    ): FileDto;
    /**
     * Получает заказ на производство через `getProcessingOrderFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getProcessingOrderFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto;
    /**
     * Получает заказ на производство через `getProcessingOrderList`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingOrderListDto`.
     */
    public function getProcessingOrderList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): ProcessingOrderListDto;
    /**
     * Получает заказ на производство через `getProcessingOrderMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getProcessingOrderMetadata(
        
    ): MetadataDto;
    /**
     * Получает дополнительное поле metadata для заказ на производство через `getProcessingOrderMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getProcessingOrderMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает дополнительное поле metadata для заказ на производство через `getProcessingOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getProcessingOrderMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает статус metadata для заказ на производство через `getProcessingOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getProcessingOrderMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает заказ на производство через `getProcessingOrderPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingOrderPositionDto`.
     */
    public function getProcessingOrderPositionById(
        string $id,
        string $positionId,
        ?string $expand = null
    ): ProcessingOrderPositionDto;
    /**
     * Получает строки документа для заказ на производство через `getProcessingOrderPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingOrderPositionListDto`.
     */
    public function getProcessingOrderPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null
    ): ProcessingOrderPositionListDto;
    /**
     * Получает шаблон для заказ на производство через `getProcessingOrderTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingOrderDto`.
     */
    public function getProcessingOrderTemplate(
        
    ): ProcessingOrderDto;
    /**
     * Обновляет заказ на производство через `updateProcessingOrder`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingOrderDto`.
     */
    public function updateProcessingOrder(
        string $id,
        ProcessingOrderDto $processingOrder,
        ?string $expand = null
    ): ProcessingOrderDto;
    /**
     * Обновляет дополнительное поле metadata для заказ на производство через `updateProcessingOrderMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateProcessingOrderMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет статус metadata для заказ на производство через `updateProcessingOrderMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateProcessingOrderMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет строки документа для заказ на производство через `updateProcessingOrderPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingOrderPositionDto`.
     */
    public function updateProcessingOrderPosition(
        string $id,
        string $positionId,
        ProcessingOrderPositionDto $processingOrderPosition,
        ?string $expand = null
    ): ProcessingOrderPositionDto;
}
