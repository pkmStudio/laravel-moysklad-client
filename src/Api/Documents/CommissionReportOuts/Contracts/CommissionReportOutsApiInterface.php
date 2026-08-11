<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\Contracts;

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
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\DTOs\CommissionReportOutDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\DTOs\CommissionReportOutListDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\DTOs\CommissionReportOutPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\DTOs\CommissionReportOutPositionListDto;

interface CommissionReportOutsApiInterface extends MoySkladApiInterface
{

    /**
     * Добавляет файлы для выданный отчет комиссионера через `addCommissionReportOutFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addCommissionReportOutFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection;
    /**
     * Создает выданный отчет комиссионера через `createCommissionReportOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportOutDto`.
     */
    public function createCommissionReportOut(
        CommissionReportOutDto $commissionReportOut,
        ?string $expand = null
    ): CommissionReportOutDto;
    /**
     * Создает выданный отчет комиссионера пачкой через `createCommissionReportOutBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<CommissionReportOutDto>
     */
    public function createCommissionReportOutBatch(
        MoySkladDtoCollection $commissionReportOuts,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает дополнительное поле metadata для выданный отчет комиссионера через `createCommissionReportOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createCommissionReportOutMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает статус metadata для выданный отчет комиссионера через `createCommissionReportOutMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createCommissionReportOutMetadataState(
        StateDto $state
    ): StateDto;
    /**
     * Создает статусы metadata для выданный отчет комиссионера пачкой через `createCommissionReportOutMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createCommissionReportOutMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection;
    /**
     * Создает строки документа для выданный отчет комиссионера через `createCommissionReportOutPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportOutPositionDto`.
     */
    public function createCommissionReportOutPosition(
        string $id,
        CommissionReportOutPositionDto $commissionReportOutPosition,
        ?string $expand = null
    ): CommissionReportOutPositionDto;
    /**
     * Создает строки документа для выданный отчет комиссионера через `createCommissionReportOutPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<CommissionReportOutPositionDto>
     */
    public function createCommissionReportOutPositions(
        string $id,
        MoySkladDtoCollection $commissionReportOutPositions,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Удаляет выданный отчет комиссионера через `deleteCommissionReportOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCommissionReportOut(
        string $id
    ): void;
    /**
     * Удаляет выданный отчет комиссионера пачкой через `deleteCommissionReportOutBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteCommissionReportOutBatch(
        MoySkladDtoCollection $commissionReportOuts
    ): MoySkladDtoCollection;
    /**
     * Удаляет выданный отчет комиссионера через `deleteCommissionReportOutFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCommissionReportOutFile(
        string $id,
        string $fileId
    ): void;
    /**
     * Удаляет дополнительное поле metadata для выданный отчет комиссионера через `deleteCommissionReportOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCommissionReportOutMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет статус metadata для выданный отчет комиссионера через `deleteCommissionReportOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCommissionReportOutMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет строки документа для выданный отчет комиссионера через `deleteCommissionReportOutPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteCommissionReportOutPosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void;
    /**
     * Удаляет строки документа для выданный отчет комиссионера пачкой через `deleteCommissionReportOutPositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteCommissionReportOutPositionsBatch(
        string $id,
        MoySkladDtoCollection $commissionReportOutPositions
    ): MoySkladDtoCollection;
    /**
     * Получает выданный отчет комиссионера через `getCommissionReportOutById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportOutDto`.
     */
    public function getCommissionReportOutById(
        string $id,
        ?string $expand = null
    ): CommissionReportOutDto;
    /**
     * Получает выданный отчет комиссионера через `getCommissionReportOutFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getCommissionReportOutFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto;
    /**
     * Получает выданный отчет комиссионера через `getCommissionReportOutList`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportOutListDto`.
     */
    public function getCommissionReportOutList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): CommissionReportOutListDto;
    /**
     * Получает выданный отчет комиссионера через `getCommissionReportOutMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getCommissionReportOutMetadata(
        
    ): MetadataDto;
    /**
     * Получает дополнительное поле metadata для выданный отчет комиссионера через `getCommissionReportOutMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getCommissionReportOutMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает дополнительное поле metadata для выданный отчет комиссионера через `getCommissionReportOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getCommissionReportOutMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает статус metadata для выданный отчет комиссионера через `getCommissionReportOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getCommissionReportOutMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает выданный отчет комиссионера через `getCommissionReportOutPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportOutPositionDto`.
     */
    public function getCommissionReportOutPositionById(
        string $id,
        string $positionId,
        ?string $expand = null
    ): CommissionReportOutPositionDto;
    /**
     * Получает строки документа для выданный отчет комиссионера через `getCommissionReportOutPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportOutPositionListDto`.
     */
    public function getCommissionReportOutPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null
    ): CommissionReportOutPositionListDto;
    /**
     * Обновляет выданный отчет комиссионера через `updateCommissionReportOut`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportOutDto`.
     */
    public function updateCommissionReportOut(
        string $id,
        CommissionReportOutDto $commissionReportOut,
        ?string $expand = null
    ): CommissionReportOutDto;
    /**
     * Обновляет дополнительное поле metadata для выданный отчет комиссионера через `updateCommissionReportOutMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateCommissionReportOutMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет статус metadata для выданный отчет комиссионера через `updateCommissionReportOutMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateCommissionReportOutMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет строки документа для выданный отчет комиссионера через `updateCommissionReportOutPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/commissionreportout/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `CommissionReportOutPositionDto`.
     */
    public function updateCommissionReportOutPosition(
        string $id,
        string $positionId,
        CommissionReportOutPositionDto $commissionReportOutPosition,
        ?string $expand = null
    ): CommissionReportOutPositionDto;
}
