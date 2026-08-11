<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Losses\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Documents\Losses\DTOs\LossDto;
use PkmStudio\MoySkladClient\Api\Documents\Losses\DTOs\LossListDto;
use PkmStudio\MoySkladClient\Api\Documents\Losses\DTOs\LossPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\Losses\DTOs\LossPositionListDto;

interface LossesApiInterface extends MoySkladApiInterface
{

    /**
     * Создает списание через `createLoss`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `LossDto`.
     */
    public function createLoss(
        LossDto $loss,
        ?string $expand = null
    ): LossDto;
    /**
     * Создает списание пачкой через `createLossBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<LossDto>
     */
    public function createLossBatch(
        MoySkladDtoCollection $losses,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает дополнительное поле metadata для списание через `createLossMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createLossMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает строки документа для списание через `createLossPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `LossPositionDto`.
     */
    public function createLossPosition(
        string $id,
        LossPositionDto $lossPosition,
        ?string $expand = null
    ): LossPositionDto;
    /**
     * Создает строки документа для списание через `createLossPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<LossPositionDto>
     */
    public function createLossPositions(
        string $id,
        MoySkladDtoCollection $lossPositions,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Удаляет списание через `deleteLoss`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteLoss(
        string $id
    ): void;
    /**
     * Удаляет списание пачкой через `deleteLossBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteLossBatch(
        MoySkladDtoCollection $losses
    ): MoySkladDtoCollection;
    /**
     * Удаляет дополнительное поле metadata для списание через `deleteLossMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteLossMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет статус metadata для списание через `deleteLossMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteLossMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет строки документа для списание через `deleteLossPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteLossPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void;
    /**
     * Удаляет строки документа для списание пачкой через `deleteLossPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteLossPositionsBatch(
        string $id,
        MoySkladDtoCollection $lossPositions
    ): MoySkladDtoCollection;
    /**
     * Получает списание через `getLossById`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `LossDto`.
     */
    public function getLossById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): LossDto;
    /**
     * Получает списание через `getLossList`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `LossListDto`.
     */
    public function getLossList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): LossListDto;
    /**
     * Получает списание через `getLossMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getLossMetadata(
        
    ): MetadataDto;
    /**
     * Получает дополнительное поле metadata для списание через `getLossMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getLossMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает дополнительное поле metadata для списание через `getLossMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getLossMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает статус metadata для списание через `getLossMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getLossMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает списание через `getLossPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `LossPositionDto`.
     */
    public function getLossPositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): LossPositionDto;
    /**
     * Получает строки документа для списание через `getLossPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `LossPositionListDto`.
     */
    public function getLossPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
        ?string $fields = null
    ): LossPositionListDto;
    /**
     * Получает шаблон для списание через `getLossTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `LossDto`.
     */
    public function getLossTemplate(
        
    ): LossDto;
    /**
     * Обновляет списание через `updateLoss`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `LossDto`.
     */
    public function updateLoss(
        string $id,
        LossDto $loss,
        ?string $expand = null,
        ?string $fields = null
    ): LossDto;
    /**
     * Обновляет дополнительное поле metadata для списание через `updateLossMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateLossMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет статус metadata для списание через `updateLossMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateLossMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет строки документа для списание через `updateLossPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/loss/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `LossPositionDto`.
     */
    public function updateLossPosition(
        string $id,
        string $positionId,
        LossPositionDto $lossPosition,
        ?string $expand = null,
        ?string $fields = null
    ): LossPositionDto;
}
