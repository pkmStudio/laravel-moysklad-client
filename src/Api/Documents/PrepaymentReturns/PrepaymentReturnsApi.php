<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\Contracts\PrepaymentReturnsApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs\PrepaymentReturnDto;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs\PrepaymentReturnListDto;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs\PrepaymentReturnPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs\PrepaymentReturnPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class PrepaymentReturnsApi extends AbstractDocumentsApi implements PrepaymentReturnsApiInterface
{

    /**
     * Создает дополнительное поле metadata для возврат предоплаты через `createPrepaymentReturnMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createPrepaymentReturnMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::PrepaymentReturn->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает статус metadata для возврат предоплаты через `createPrepaymentReturnMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createPrepaymentReturnMetadataState(
        StateDto $state
    ): StateDto {
        return $this->postDto(EntityType::PrepaymentReturn->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
    /**
     * Создает статусы metadata для возврат предоплаты пачкой через `createPrepaymentReturnMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createPrepaymentReturnMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::PrepaymentReturn->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
    /**
     * Удаляет возврат предоплаты через `deletePrepaymentReturn`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePrepaymentReturn(
        string $id
    ): void {
        $this->deleteVoid(EntityType::PrepaymentReturn->endpoint()."/${id}", []);
    }
    /**
     * Удаляет дополнительное поле metadata для возврат предоплаты через `deletePrepaymentReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePrepaymentReturnMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::PrepaymentReturn->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для возврат предоплаты через `deletePrepaymentReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deletePrepaymentReturnMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::PrepaymentReturn->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Получает возврат предоплаты через `getPrepaymentReturnById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PrepaymentReturnDto`.
     */
    public function getPrepaymentReturnById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): PrepaymentReturnDto {
        return $this->getDto(EntityType::PrepaymentReturn->endpoint()."/${id}", compact('expand', 'fields'), PrepaymentReturnDto::class);
    }
    /**
     * Получает возврат предоплаты через `getPrepaymentReturnList`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PrepaymentReturnListDto`.
     */
    public function getPrepaymentReturnList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): PrepaymentReturnListDto {
        return $this->getDto(EntityType::PrepaymentReturn->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), PrepaymentReturnListDto::class);
    }
    /**
     * Получает возврат предоплаты через `getPrepaymentReturnMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getPrepaymentReturnMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::PrepaymentReturn->endpoint().'/metadata', [], MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для возврат предоплаты через `getPrepaymentReturnMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getPrepaymentReturnMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::PrepaymentReturn->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для возврат предоплаты через `getPrepaymentReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getPrepaymentReturnMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::PrepaymentReturn->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для возврат предоплаты через `getPrepaymentReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getPrepaymentReturnMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::PrepaymentReturn->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает возврат предоплаты через `getPrepaymentReturnPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PrepaymentReturnPositionDto`.
     */
    public function getPrepaymentReturnPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): PrepaymentReturnPositionDto {
        return $this->getDto(EntityType::PrepaymentReturn->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand', 'fields'), PrepaymentReturnPositionDto::class);
    }
    /**
     * Получает строки документа для возврат предоплаты через `getPrepaymentReturnPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `PrepaymentReturnPositionListDto`.
     */
    public function getPrepaymentReturnPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): PrepaymentReturnPositionListDto {
        return $this->getDto(EntityType::PrepaymentReturn->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand', 'fields'), PrepaymentReturnPositionListDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для возврат предоплаты через `updatePrepaymentReturnMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updatePrepaymentReturnMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::PrepaymentReturn->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для возврат предоплаты через `updatePrepaymentReturnMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepaymentreturn/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updatePrepaymentReturnMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::PrepaymentReturn->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
}
