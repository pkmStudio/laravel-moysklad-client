<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns;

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
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\Contracts\PurchaseReturnsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\DTOs\PurchaseReturnDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\DTOs\PurchaseReturnListDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\DTOs\PurchaseReturnPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\DTOs\PurchaseReturnPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class PurchaseReturnsApi extends AbstractDocumentsApi implements PurchaseReturnsApiInterface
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PurchaseReturn->endpoint()."/${id}".'/files', $files, [], FileDto::class);
    }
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
    ): PurchaseReturnDto {
        return $this->postDto(EntityType::PurchaseReturn->endpoint(), $purchaseReturn, compact('expand'), PurchaseReturnDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PurchaseReturn->endpoint().'/batch', $purchaseReturns, compact('expand'), PurchaseReturnDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::PurchaseReturn->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->postDto(EntityType::PurchaseReturn->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PurchaseReturn->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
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
    ): PurchaseReturnPositionDto {
        return $this->postDto(EntityType::PurchaseReturn->endpoint()."/${id}".'/positions', $purchaseReturnPosition, compact('expand'), PurchaseReturnPositionDto::class);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PurchaseReturn->endpoint()."/${id}".'/positions'.'/batch', $purchaseReturnPositions, compact('expand'), PurchaseReturnPositionDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PurchaseReturn->endpoint()."/${id}", []);
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PurchaseReturn->endpoint().'/delete', $purchaseReturns, [], DeleteResultDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PurchaseReturn->endpoint()."/${id}".'/files'."/${fileId}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PurchaseReturn->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PurchaseReturn->endpoint().'/metadata'.'/states'."/${id}", []);
    }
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
    ): void {
        $this->deleteVoid(EntityType::PurchaseReturn->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'));
    }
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PurchaseReturn->endpoint()."/${id}".'/positions'.'/delete', $purchaseReturnPositions, [], DeleteResultDto::class);
    }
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
    ): PurchaseReturnDto {
        return $this->getDto(EntityType::PurchaseReturn->endpoint()."/${id}", compact('expand', 'fields'), PurchaseReturnDto::class);
    }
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
    ): FileListDto {
        return $this->getDto(EntityType::PurchaseReturn->endpoint()."/${id}".'/files', compact('limit', 'offset'), FileListDto::class);
    }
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
    ): PurchaseReturnListDto {
        return $this->getDto(EntityType::PurchaseReturn->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), PurchaseReturnListDto::class);
    }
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
    ): MetadataDto {
        return $this->getDto(EntityType::PurchaseReturn->endpoint().'/metadata', compact('expand'), MetadataDto::class);
    }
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
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::PurchaseReturn->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::PurchaseReturn->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->getDto(EntityType::PurchaseReturn->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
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
    ): PurchaseReturnPositionDto {
        return $this->getDto(EntityType::PurchaseReturn->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand', 'fields'), PurchaseReturnPositionDto::class);
    }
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
    ): PurchaseReturnPositionListDto {
        return $this->getDto(EntityType::PurchaseReturn->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand', 'fields'), PurchaseReturnPositionListDto::class);
    }
    /**
     * Получает шаблон для возврат поставщику через `getPurchaseReturnTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/purchasereturn/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PurchaseReturnDto`.
     */
    public function getPurchaseReturnTemplate(
        
    ): PurchaseReturnDto {
        return $this->putDto(EntityType::PurchaseReturn->endpoint().'/new', null, [], PurchaseReturnDto::class);
    }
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
    ): PurchaseReturnDto {
        return $this->putDto(EntityType::PurchaseReturn->endpoint()."/${id}", $purchaseReturn, compact('expand', 'fields'), PurchaseReturnDto::class);
    }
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
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::PurchaseReturn->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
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
    ): StateDto {
        return $this->putDto(EntityType::PurchaseReturn->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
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
    ): PurchaseReturnPositionDto {
        return $this->putDto(EntityType::PurchaseReturn->endpoint()."/${id}".'/positions'."/${positionId}", $purchaseReturnPosition, compact('expand', 'fields'), PurchaseReturnPositionDto::class);
    }
}
