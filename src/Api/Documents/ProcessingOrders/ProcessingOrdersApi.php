<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders;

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
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\Contracts\ProcessingOrdersApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderListDto;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs\ProcessingOrderPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class ProcessingOrdersApi extends AbstractDocumentsApi implements ProcessingOrdersApiInterface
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::ProcessingOrder->endpoint()."/${id}".'/files', $files, [], FileDto::class);
    }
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
    ): ProcessingOrderDto {
        return $this->postDto(EntityType::ProcessingOrder->endpoint(), $processingOrder, compact('expand'), ProcessingOrderDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::ProcessingOrder->endpoint().'/batch', $processingOrders, compact('expand'), ProcessingOrderDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::ProcessingOrder->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->postDto(EntityType::ProcessingOrder->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::ProcessingOrder->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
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
    ): ProcessingOrderPositionDto {
        return $this->postDto(EntityType::ProcessingOrder->endpoint()."/${id}".'/positions', $processingOrderPosition, compact('expand'), ProcessingOrderPositionDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::ProcessingOrder->endpoint()."/${id}".'/positions'.'/batch', $processingOrderPositions, compact('expand'), ProcessingOrderPositionDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::ProcessingOrder->endpoint()."/${id}", []);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::ProcessingOrder->endpoint().'/delete', $processingOrders, [], DeleteResultDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::ProcessingOrder->endpoint()."/${id}".'/files'."/${fileId}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::ProcessingOrder->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::ProcessingOrder->endpoint().'/metadata'.'/states'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::ProcessingOrder->endpoint()."/${id}".'/positions'."/${positionId}", []);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::ProcessingOrder->endpoint()."/${id}".'/positions'.'/delete', $processingOrderPositions, [], DeleteResultDto::class);
    }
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
    ): ProcessingOrderDto {
        return $this->getDto(EntityType::ProcessingOrder->endpoint()."/${id}", compact('expand'), ProcessingOrderDto::class);
    }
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
    ): FileDto {
        return $this->getDto(EntityType::ProcessingOrder->endpoint()."/${id}".'/files'."/${fileId}", [], FileDto::class);
    }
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
    ): FileListDto {
        return $this->getDto(EntityType::ProcessingOrder->endpoint()."/${id}".'/files', compact('limit', 'offset'), FileListDto::class);
    }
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
    ): ProcessingOrderListDto {
        return $this->getDto(EntityType::ProcessingOrder->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), ProcessingOrderListDto::class);
    }
    /**
     * Получает заказ на производство через `getProcessingOrderMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getProcessingOrderMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::ProcessingOrder->endpoint().'/metadata', [], MetadataDto::class);
    }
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
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::ProcessingOrder->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::ProcessingOrder->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->getDto(EntityType::ProcessingOrder->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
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
    ): ProcessingOrderPositionDto {
        return $this->getDto(EntityType::ProcessingOrder->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'), ProcessingOrderPositionDto::class);
    }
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
    ): ProcessingOrderPositionListDto {
        return $this->getDto(EntityType::ProcessingOrder->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand'), ProcessingOrderPositionListDto::class);
    }
    /**
     * Получает шаблон для заказ на производство через `getProcessingOrderTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/processingorder/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `ProcessingOrderDto`.
     */
    public function getProcessingOrderTemplate(
        
    ): ProcessingOrderDto {
        return $this->putDto(EntityType::ProcessingOrder->endpoint().'/new', null, [], ProcessingOrderDto::class);
    }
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
    ): ProcessingOrderDto {
        return $this->putDto(EntityType::ProcessingOrder->endpoint()."/${id}", $processingOrder, compact('expand'), ProcessingOrderDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::ProcessingOrder->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->putDto(EntityType::ProcessingOrder->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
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
    ): ProcessingOrderPositionDto {
        return $this->putDto(EntityType::ProcessingOrder->endpoint()."/${id}".'/positions'."/${positionId}", $processingOrderPosition, compact('expand'), ProcessingOrderPositionDto::class);
    }
}
