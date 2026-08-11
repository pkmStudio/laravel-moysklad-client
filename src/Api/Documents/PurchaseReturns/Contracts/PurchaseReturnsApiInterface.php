<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\Contracts;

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
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\DTOs\PurchaseReturnDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\DTOs\PurchaseReturnListDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\DTOs\PurchaseReturnPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\DTOs\PurchaseReturnPositionListDto;

interface PurchaseReturnsApiInterface extends MoySkladApiInterface
{

    /**
     * Добавляет файлы для возврат поставщику через `addPurchaseReturnFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addPurchaseReturnFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection;
    /**
     * Создает возврат поставщику через `createPurchaseReturn`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseReturnDto`.
     */
    public function createPurchaseReturn(
        PurchaseReturnDto $purchaseReturn,
        ?string $expand = null
    ): PurchaseReturnDto;
    /**
     * Создает возврат поставщику пачкой через `createPurchaseReturnBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<PurchaseReturnDto>
     */
    public function createPurchaseReturnBatch(
        MoySkladDtoCollection $purchaseReturns,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает дополнительное поле metadata для возврат поставщику через `createPurchaseReturnMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createPurchaseReturnMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает статус metadata для возврат поставщику через `createPurchaseReturnMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createPurchaseReturnMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает статусы metadata для возврат поставщику пачкой через `createPurchaseReturnMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createPurchaseReturnMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection;
    /**
     * Создает строки документа для возврат поставщику через `createPurchaseReturnPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseReturnPositionDto`.
     */
    public function createPurchaseReturnPosition(
        string $id,
        PurchaseReturnPositionDto $purchaseReturnPosition,
        ?string $expand = null
    ): PurchaseReturnPositionDto;
    /**
     * Создает строки документа для возврат поставщику через `createPurchaseReturnPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<PurchaseReturnPositionDto>
     */
    public function createPurchaseReturnPositions(
        string $id,
        MoySkladDtoCollection $purchaseReturnPositions,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Удаляет возврат поставщику через `deletePurchaseReturn`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePurchaseReturn(
        string $id
    ): void;
    /**
     * Удаляет возврат поставщику пачкой через `deletePurchaseReturnBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deletePurchaseReturnBatch(
        MoySkladDtoCollection $purchaseReturns
    ): MoySkladDtoCollection;
    /**
     * Удаляет возврат поставщику через `deletePurchaseReturnFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePurchaseReturnFile(
        string $id,
        string $fileId
    ): void;
    /**
     * Удаляет дополнительное поле metadata для возврат поставщику через `deletePurchaseReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePurchaseReturnMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет статус metadata для возврат поставщику через `deletePurchaseReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePurchaseReturnMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет строки документа для возврат поставщику через `deletePurchaseReturnPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePurchaseReturnPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void;
    /**
     * Удаляет строки документа для возврат поставщику через `deletePurchaseReturnPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deletePurchaseReturnPositions(
        string $id,
        MoySkladDtoCollection $purchaseReturnPositions
    ): MoySkladDtoCollection;
    /**
     * Получает возврат поставщику через `getPurchaseReturnById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseReturnDto`.
     */
    public function getPurchaseReturnById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): PurchaseReturnDto;
    /**
     * Получает возврат поставщику через `getPurchaseReturnFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getPurchaseReturnFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto;
    /**
     * Получает возврат поставщику через `getPurchaseReturnList`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseReturnListDto`.
     */
    public function getPurchaseReturnList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): PurchaseReturnListDto;
    /**
     * Получает возврат поставщику через `getPurchaseReturnMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getPurchaseReturnMetadata(
        ?string $expand = null
    ): MetadataDto;
    /**
     * Получает дополнительное поле metadata для возврат поставщику через `getPurchaseReturnMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getPurchaseReturnMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает дополнительное поле metadata для возврат поставщику через `getPurchaseReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getPurchaseReturnMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает статус metadata для возврат поставщику через `getPurchaseReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getPurchaseReturnMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает возврат поставщику через `getPurchaseReturnPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseReturnPositionDto`.
     */
    public function getPurchaseReturnPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): PurchaseReturnPositionDto;
    /**
     * Получает строки документа для возврат поставщику через `getPurchaseReturnPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseReturnPositionListDto`.
     */
    public function getPurchaseReturnPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): PurchaseReturnPositionListDto;
    /**
     * Получает шаблон для возврат поставщику через `getPurchaseReturnTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseReturnDto`.
     */
    public function getPurchaseReturnTemplate(
        
    ): PurchaseReturnDto;
    /**
     * Обновляет возврат поставщику через `updatePurchaseReturn`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseReturnDto`.
     */
    public function updatePurchaseReturn(
        string $id,
        PurchaseReturnDto $purchaseReturn,
        ?string $expand = null,
        ?string $fields = null
    ): PurchaseReturnDto;
    /**
     * Обновляет дополнительное поле metadata для возврат поставщику через `updatePurchaseReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updatePurchaseReturnMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет статус metadata для возврат поставщику через `updatePurchaseReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updatePurchaseReturnMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет строки документа для возврат поставщику через `updatePurchaseReturnPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseReturnPositionDto`.
     */
    public function updatePurchaseReturnPosition(
        string $id,
        string $positionId,
        PurchaseReturnPositionDto $purchaseReturnPosition,
        ?string $expand = null,
        ?string $fields = null
    ): PurchaseReturnPositionDto;
}
