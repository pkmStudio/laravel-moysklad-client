<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Moves\Contracts;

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
use PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs\MoveDto;
use PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs\MoveListDto;
use PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs\MovePositionDto;
use PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs\MovePositionListDto;

interface MovesApiInterface extends MoySkladApiInterface
{

    /**
     * Создает или выполняет перемещение через `addMoveFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addMoveFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection;
    /**
     * Создает или выполняет перемещение через `createMove`.
     *
     * Шаги:
     * 1. Собирает path `entity/move` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoveDto`.
     */
    public function createMove(
        MoveDto $move,
        ?string $expand = null
    ): MoveDto;
    /**
     * Создает или выполняет перемещение через `createMoveBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<MoveDto>
     */
    public function createMoveBatch(
        MoySkladDtoCollection $moves,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Создает или выполняет перемещение через `createMoveMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createMoveMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Создает или выполняет перемещение через `createMovePosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MovePositionDto`.
     */
    public function createMovePosition(
        string $id,
        MovePositionDto $movePosition,
        ?string $expand = null
    ): MovePositionDto;
    /**
     * Создает или выполняет перемещение через `createMovePositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<MovePositionDto>
     */
    public function createMovePositions(
        string $id,
        MoySkladDtoCollection $movePositions,
        ?string $expand = null
    ): MoySkladDtoCollection;
    /**
     * Удаляет перемещение через `deleteMove`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteMove(
        string $id
    ): void;
    /**
     * Создает или выполняет перемещение через `deleteMoveBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteMoveBatch(
        MoySkladDtoCollection $moves
    ): MoySkladDtoCollection;
    /**
     * Удаляет перемещение через `deleteMoveFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteMoveFile(
        string $id,
        string $fileId
    ): void;
    /**
     * Удаляет перемещение через `deleteMoveMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteMoveMetadataAttributeById(
        string $id
    ): void;
    /**
     * Удаляет перемещение через `deleteMoveMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteMoveMetadataStateById(
        string $id
    ): void;
    /**
     * Удаляет перемещение через `deleteMovePosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteMovePosition(
        string $id,
        string $positionId,
        ?string $expand = null
    ): void;
    /**
     * Создает или выполняет перемещение через `deleteMovePositionsBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteMovePositionsBatch(
        string $id,
        MoySkladDtoCollection $movePositions
    ): MoySkladDtoCollection;
    /**
     * Получает перемещение через `getMoveById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoveDto`.
     */
    public function getMoveById(
        string $id,
        ?string $expand = null,
        ?string $fields = null
    ): MoveDto;
    /**
     * Получает перемещение через `getMoveFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getMoveFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto;
    /**
     * Получает перемещение через `getMoveList`.
     *
     * Шаги:
     * 1. Собирает path `entity/move` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoveListDto`.
     */
    public function getMoveList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): MoveListDto;
    /**
     * Получает перемещение через `getMoveMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getMoveMetadata(
        
    ): MetadataDto;
    /**
     * Получает перемещение через `getMoveMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getMoveMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
    /**
     * Получает перемещение через `getMoveMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getMoveMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto;
    /**
     * Получает перемещение через `getMoveMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getMoveMetadataStateById(
        string $id
    ): StateDto;
    /**
     * Получает перемещение через `getMovePositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MovePositionDto`.
     */
    public function getMovePositionById(
        string $id,
        string $positionId,
        ?string $expand = null,
        ?string $fields = null
    ): MovePositionDto;
    /**
     * Получает перемещение через `getMovePositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MovePositionListDto`.
     */
    public function getMovePositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        ?string $expand = null,
        ?string $fields = null
    ): MovePositionListDto;
    /**
     * Обновляет или формирует перемещение через `getMoveTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoveDto`.
     */
    public function getMoveTemplate(
        
    ): MoveDto;
    /**
     * Обновляет или формирует перемещение через `updateMove`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoveDto`.
     */
    public function updateMove(
        string $id,
        MoveDto $move,
        ?string $expand = null,
        ?string $fields = null
    ): MoveDto;
    /**
     * Обновляет или формирует перемещение через `updateMoveMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateMoveMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Обновляет или формирует перемещение через `updateMoveMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateMoveMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto;
    /**
     * Обновляет или формирует перемещение через `updateMovePosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MovePositionDto`.
     */
    public function updateMovePosition(
        string $id,
        string $positionId,
        MovePositionDto $movePosition,
        ?string $expand = null,
        ?string $fields = null
    ): MovePositionDto;
}
