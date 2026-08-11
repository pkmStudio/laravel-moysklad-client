<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Demands;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\Demands\Contracts\DemandsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs\DemandDto;
use PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs\DemandListDto;
use PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs\DemandPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs\DemandPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class DemandsApi extends AbstractDocumentsApi implements DemandsApiInterface
{

    /**
     * Создает отгрузку через `createDemand`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandDto`.
     */
    public function createDemand(
        DemandDto $demand,
        ?string $expand = null
    ): DemandDto {
        return $this->postDto(EntityType::Demand->endpoint(), $demand, compact('expand'), DemandDto::class);
    }
    /**
     * Создает отгрузку пачкой через `createDemandBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DemandDto>
     */
    public function createDemandBatch(
        MoySkladDtoCollection $demands,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Demand->endpoint().'/batch', $demands, compact('expand'), DemandDto::class);
    }
    /**
     * Создает дополнительное поле metadata для отгрузку через `createDemandMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createDemandMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::Demand->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает строки документа для отгрузку через `createDemandPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandPositionDto`.
     */
    public function createDemandPosition(
        string $id,
        DemandPositionDto $demandPosition,
        ?string $expand = null
    ): DemandPositionDto {
        return $this->postDto(EntityType::Demand->endpoint()."/${id}".'/positions', $demandPosition, compact('expand'), DemandPositionDto::class);
    }
    /**
     * Создает строки документа для отгрузку через `createDemandPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DemandPositionDto>
     */
    public function createDemandPositions(
        string $id,
        MoySkladDtoCollection $demandPositions,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Demand->endpoint()."/${id}".'/positions'.'/batch', $demandPositions, compact('expand'), DemandPositionDto::class);
    }
    /**
     * Удаляет отгрузку через `deleteDemand`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteDemand(
        string $id
    ): void {
        $this->deleteVoid(EntityType::Demand->endpoint()."/${id}", []);
    }
    /**
     * Удаляет отгрузку пачкой через `deleteDemandBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteDemandBatch(
        MoySkladDtoCollection $demands
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Demand->endpoint().'/delete', $demands, [], DeleteResultDto::class);
    }
    /**
     * Удаляет дополнительное поле metadata для отгрузку через `deleteDemandMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteDemandMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::Demand->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для отгрузку через `deleteDemandMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteDemandMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::Demand->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Удаляет строки документа для отгрузку через `deleteDemandPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteDemandPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void {
        $this->deleteVoid(EntityType::Demand->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'));
    }
    /**
     * Удаляет строки документа для отгрузку пачкой через `deleteDemandPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteDemandPositionsBatch(
        string $id,
        MoySkladDtoCollection $demandPositions
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Demand->endpoint()."/${id}".'/positions'.'/delete', $demandPositions, [], DeleteResultDto::class);
    }
    /**
     * Получает отгрузку через `getDemandById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandDto`.
     */
    public function getDemandById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): DemandDto {
        return $this->getDto(EntityType::Demand->endpoint()."/${id}", compact('expand', 'fields'), DemandDto::class);
    }
    /**
     * Получает отгрузку через `getDemandList`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandListDto`.
     */
    public function getDemandList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): DemandListDto {
        return $this->getDto(EntityType::Demand->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), DemandListDto::class);
    }
    /**
     * Получает отгрузку через `getDemandMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getDemandMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::Demand->endpoint().'/metadata', [], MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для отгрузку через `getDemandMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getDemandMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::Demand->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для отгрузку через `getDemandMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getDemandMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::Demand->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для отгрузку через `getDemandMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getDemandMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::Demand->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает отгрузку через `getDemandPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandPositionDto`.
     */
    public function getDemandPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): DemandPositionDto {
        return $this->getDto(EntityType::Demand->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand', 'fields'), DemandPositionDto::class);
    }
    /**
     * Получает строки документа для отгрузку через `getDemandPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandPositionListDto`.
     */
    public function getDemandPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): DemandPositionListDto {
        return $this->getDto(EntityType::Demand->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand', 'fields'), DemandPositionListDto::class);
    }
    /**
     * Получает шаблон для отгрузку через `getDemandTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandDto`.
     */
    public function getDemandTemplate(
        
    ): DemandDto {
        return $this->putDto(EntityType::Demand->endpoint().'/new', null, [], DemandDto::class);
    }
    /**
     * Обновляет отгрузку через `updateDemand`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandDto`.
     */
    public function updateDemand(
        string $id,
        DemandDto $demand,
        ?string $expand = null,
        ?string $fields = null
    ): DemandDto {
        return $this->putDto(EntityType::Demand->endpoint()."/${id}", $demand, compact('expand', 'fields'), DemandDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для отгрузку через `updateDemandMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateDemandMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::Demand->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для отгрузку через `updateDemandMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateDemandMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::Demand->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
    /**
     * Обновляет строки документа для отгрузку через `updateDemandPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/demand/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `DemandPositionDto`.
     */
    public function updateDemandPosition(
        string $id,
        string $positionId,
        DemandPositionDto $demandPosition,
        ?string $expand = null,
        ?string $fields = null
    ): DemandPositionDto {
        return $this->putDto(EntityType::Demand->endpoint()."/${id}".'/positions'."/${positionId}", $demandPosition, compact('expand', 'fields'), DemandPositionDto::class);
    }
}
