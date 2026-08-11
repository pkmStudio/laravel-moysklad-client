<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\Contracts\CommissionReportInsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs\CommissionReportInDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs\CommissionReportInListDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs\CommissionReportInPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs\CommissionReportInPositionListDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs\CommissionReportInReturnedPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs\CommissionReportInReturnedPositionListDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class CommissionReportInsApi extends AbstractDocumentsApi implements CommissionReportInsApiInterface
{

    /**
     * Создает полученный отчет комиссионера через `createCommissionReportIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportInDto`.
     */
    public function createCommissionReportIn(
        CommissionReportInDto $commissionReportIn,
        ?string $expand = null
    ): CommissionReportInDto {
        return $this->postDto(EntityType::CommissionReportIn->endpoint(), $commissionReportIn, compact('expand'), CommissionReportInDto::class);
    }
    /**
     * Создает полученный отчет комиссионера пачкой через `createCommissionReportInBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<CommissionReportInDto>
     */
    public function createCommissionReportInBatch(
        MoySkladDtoCollection $commissionReportIns,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CommissionReportIn->endpoint().'/batch', $commissionReportIns, compact('expand'), CommissionReportInDto::class);
    }
    /**
     * Создает дополнительное поле metadata для полученный отчет комиссионера через `createCommissionReportInMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createCommissionReportInMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::CommissionReportIn->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает статус metadata для полученный отчет комиссионера через `createCommissionReportInMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createCommissionReportInMetadataState(
        StateDto $state
    ): StateDto {
        return $this->postDto(EntityType::CommissionReportIn->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
    /**
     * Создает статусы metadata для полученный отчет комиссионера пачкой через `createCommissionReportInMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createCommissionReportInMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CommissionReportIn->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
    /**
     * Создает строки документа для полученный отчет комиссионера через `createCommissionReportInPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportInPositionDto`.
     */
    public function createCommissionReportInPosition(
        string $id,
        CommissionReportInPositionDto $commissionReportInPosition,
        ?string $expand = null
    ): CommissionReportInPositionDto {
        return $this->postDto(EntityType::CommissionReportIn->endpoint()."/${id}".'/positions', $commissionReportInPosition, compact('expand'), CommissionReportInPositionDto::class);
    }
    /**
     * Создает строки документа для полученный отчет комиссионера через `createCommissionReportInPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<CommissionReportInPositionDto>
     */
    public function createCommissionReportInPositions(
        string $id,
        MoySkladDtoCollection $commissionReportInPositions,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CommissionReportIn->endpoint()."/${id}".'/positions'.'/batch', $commissionReportInPositions, compact('expand'), CommissionReportInPositionDto::class);
    }
    /**
     * Создает строки документа для полученный отчет комиссионера через `createCommissionReportInReturnedPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/returntocommissionerpositions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportInReturnedPositionDto`.
     */
    public function createCommissionReportInReturnedPositions(
        string $id,
        CommissionReportInReturnedPositionDto $commissionReportInReturnedPosition,
        ?string $expand = null
    ): CommissionReportInReturnedPositionDto {
        return $this->postDto(EntityType::CommissionReportIn->endpoint()."/${id}".'/returntocommissionerpositions', $commissionReportInReturnedPosition, compact('expand'), CommissionReportInReturnedPositionDto::class);
    }
    /**
     * Удаляет полученный отчет комиссионера через `deleteCommissionReportIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCommissionReportIn(
        string $id
    ): void {
        $this->deleteVoid(EntityType::CommissionReportIn->endpoint()."/${id}", []);
    }
    /**
     * Удаляет полученный отчет комиссионера пачкой через `deleteCommissionReportInBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteCommissionReportInBatch(
        MoySkladDtoCollection $commissionReportIns
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CommissionReportIn->endpoint().'/delete', $commissionReportIns, [], DeleteResultDto::class);
    }
    /**
     * Удаляет дополнительное поле metadata для полученный отчет комиссионера через `deleteCommissionReportInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCommissionReportInMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::CommissionReportIn->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для полученный отчет комиссионера через `deleteCommissionReportInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCommissionReportInMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::CommissionReportIn->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Удаляет строки документа для полученный отчет комиссионера через `deleteCommissionReportInPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCommissionReportInPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void {
        $this->deleteVoid(EntityType::CommissionReportIn->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'));
    }
    /**
     * Удаляет строки документа для полученный отчет комиссионера пачкой через `deleteCommissionReportInPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteCommissionReportInPositionsBatch(
        string $id,
        MoySkladDtoCollection $commissionReportInPositions
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CommissionReportIn->endpoint()."/${id}".'/positions'.'/delete', $commissionReportInPositions, [], DeleteResultDto::class);
    }
    /**
     * Удаляет строки документа для полученный отчет комиссионера через `deleteCommissionReportInReturnedPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCommissionReportInReturnedPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void {
        $this->deleteVoid(EntityType::CommissionReportIn->endpoint()."/${id}".'/returntocommissionerpositions'."/${positionId}", compact('expand'));
    }
    /**
     * Удаляет строки документа для полученный отчет комиссионера пачкой через `deleteCommissionReportInReturnedPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/returntocommissionerpositions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteCommissionReportInReturnedPositionsBatch(
        string $id,
        MoySkladDtoCollection $commissionReportInReturnedPositions
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::CommissionReportIn->endpoint()."/${id}".'/returntocommissionerpositions'.'/delete', $commissionReportInReturnedPositions, [], DeleteResultDto::class);
    }
    /**
     * Получает полученный отчет комиссионера через `getCommissionReportInById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportInDto`.
     */
    public function getCommissionReportInById(
        string $id,
        ?string $expand = null
    ): CommissionReportInDto {
        return $this->getDto(EntityType::CommissionReportIn->endpoint()."/${id}", compact('expand'), CommissionReportInDto::class);
    }
    /**
     * Получает полученный отчет комиссионера через `getCommissionReportInList`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportInListDto`.
     */
    public function getCommissionReportInList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): CommissionReportInListDto {
        return $this->getDto(EntityType::CommissionReportIn->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), CommissionReportInListDto::class);
    }
    /**
     * Получает полученный отчет комиссионера через `getCommissionReportInMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getCommissionReportInMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::CommissionReportIn->endpoint().'/metadata', [], MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для полученный отчет комиссионера через `getCommissionReportInMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getCommissionReportInMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::CommissionReportIn->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для полученный отчет комиссионера через `getCommissionReportInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getCommissionReportInMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::CommissionReportIn->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для полученный отчет комиссионера через `getCommissionReportInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getCommissionReportInMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::CommissionReportIn->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает полученный отчет комиссионера через `getCommissionReportInPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportInPositionDto`.
     */
    public function getCommissionReportInPositionById(
        string $id,
        string $positionId,
        ?string $expand = null
    ): CommissionReportInPositionDto {
        return $this->getDto(EntityType::CommissionReportIn->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'), CommissionReportInPositionDto::class);
    }
    /**
     * Получает строки документа для полученный отчет комиссионера через `getCommissionReportInPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportInPositionListDto`.
     */
    public function getCommissionReportInPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null
    ): CommissionReportInPositionListDto {
        return $this->getDto(EntityType::CommissionReportIn->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand'), CommissionReportInPositionListDto::class);
    }
    /**
     * Получает полученный отчет комиссионера через `getCommissionReportInReturnedPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportInReturnedPositionDto`.
     */
    public function getCommissionReportInReturnedPositionById(
        string $id,
        string $positionId,
        ?string $expand = null
    ): CommissionReportInReturnedPositionDto {
        return $this->getDto(EntityType::CommissionReportIn->endpoint()."/${id}".'/returntocommissionerpositions'."/${positionId}", compact('expand'), CommissionReportInReturnedPositionDto::class);
    }
    /**
     * Получает строки документа для полученный отчет комиссионера через `getCommissionReportInReturnedPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/returntocommissionerpositions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportInReturnedPositionListDto`.
     */
    public function getCommissionReportInReturnedPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null
    ): CommissionReportInReturnedPositionListDto {
        return $this->getDto(EntityType::CommissionReportIn->endpoint()."/${id}".'/returntocommissionerpositions', compact('limit', 'offset', 'expand'), CommissionReportInReturnedPositionListDto::class);
    }
    /**
     * Обновляет полученный отчет комиссионера через `updateCommissionReportIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportInDto`.
     */
    public function updateCommissionReportIn(
        string $id,
        CommissionReportInDto $commissionReportIn,
        ?string $expand = null
    ): CommissionReportInDto {
        return $this->putDto(EntityType::CommissionReportIn->endpoint()."/${id}", $commissionReportIn, compact('expand'), CommissionReportInDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для полученный отчет комиссионера через `updateCommissionReportInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateCommissionReportInMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::CommissionReportIn->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для полученный отчет комиссионера через `updateCommissionReportInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateCommissionReportInMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::CommissionReportIn->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
    /**
     * Обновляет строки документа для полученный отчет комиссионера через `updateCommissionReportInPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportInPositionDto`.
     */
    public function updateCommissionReportInPosition(
        string $id,
        string $positionId,
        CommissionReportInPositionDto $commissionReportInPosition,
        ?string $expand = null
    ): CommissionReportInPositionDto {
        return $this->putDto(EntityType::CommissionReportIn->endpoint()."/${id}".'/positions'."/${positionId}", $commissionReportInPosition, compact('expand'), CommissionReportInPositionDto::class);
    }
    /**
     * Обновляет строки документа для полученный отчет комиссионера через `updateCommissionReportInReturnedPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportInReturnedPositionDto`.
     */
    public function updateCommissionReportInReturnedPosition(
        string $id,
        string $positionId,
        CommissionReportInReturnedPositionDto $commissionReportInReturnedPosition,
        ?string $expand = null
    ): CommissionReportInReturnedPositionDto {
        return $this->putDto(EntityType::CommissionReportIn->endpoint()."/${id}".'/returntocommissionerpositions'."/${positionId}", $commissionReportInReturnedPosition, compact('expand'), CommissionReportInReturnedPositionDto::class);
    }
}
