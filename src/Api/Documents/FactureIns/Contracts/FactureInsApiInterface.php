<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\FactureIns\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\FactureIns\DTOs\FactureInDto;
use PkmStudio\MoySkladClient\Api\Documents\FactureIns\DTOs\FactureInListDto;

interface FactureInsApiInterface extends MoySkladApiInterface
{

    /**
     * Создает полученный счет-фактуру через `createFactureIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureInDto`.
     */
    public function createFactureIn(
        FactureInDto $factureIn,
        ?string $expand = null
    ): FactureInDto;
    /**
     * Создает дополнительное поле metadata для полученный счет-фактуру через `createFactureInMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createFactureInMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает статус metadata для полученный счет-фактуру через `createFactureInMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createFactureInMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает статусы metadata для полученный счет-фактуру пачкой через `createFactureInMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createFactureInMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection;
    /**
     * Создает полученный счет-фактуру пачкой через `createFactureInsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<FactureInDto>
     */
    public function createFactureInsBatch(
        MoySkladDtoCollection $factureIns,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Удаляет полученный счет-фактуру через `deleteFactureIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteFactureIn(
        string $id
    ): void;
    /**
     * Удаляет дополнительное поле metadata для полученный счет-фактуру через `deleteFactureInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteFactureInMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет статус metadata для полученный счет-фактуру через `deleteFactureInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteFactureInMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет полученный счет-фактуру пачкой через `deleteFactureInsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteFactureInsBatch(
        MoySkladDtoCollection $factureIns
    ): MoySkladDtoCollection;
    /**
     * Получает полученный счет-фактуру через `getFactureInById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureInDto`.
     */
    public function getFactureInById(
        string $id,
        ?string $expand = null
    ): FactureInDto;
    /**
     * Получает полученный счет-фактуру через `getFactureInMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getFactureInMetadata(
        ?string $expand = null
    ): MetadataDto;
    /**
     * Получает дополнительное поле metadata для полученный счет-фактуру через `getFactureInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getFactureInMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает список дополнительных полей metadata для полученный счет-фактуру через `getFactureInMetadataAttributes`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getFactureInMetadataAttributes(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает статус metadata для полученный счет-фактуру через `getFactureInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getFactureInMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает шаблон для полученный счет-фактуру через `getFactureInTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureInDto`.
     */
    public function getFactureInTemplate(
        
    ): FactureInDto;
    /**
     * Получает полученный счет-фактуру через `getFactureIns`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureInListDto`.
     */
    public function getFactureIns(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): FactureInListDto;
    /**
     * Обновляет полученный счет-фактуру через `updateFactureIn`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FactureInDto`.
     */
    public function updateFactureIn(
        string $id,
        FactureInDto $factureIn,
        ?string $expand = null
    ): FactureInDto;
    /**
     * Обновляет дополнительное поле metadata для полученный счет-фактуру через `updateFactureInMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateFactureInMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет статус metadata для полученный счет-фактуру через `updateFactureInMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/facturein/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateFactureInMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
}
