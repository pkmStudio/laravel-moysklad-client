<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Moves;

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
use PkmStudio\MoySkladClient\Api\Documents\Moves\Contracts\MovesApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs\MoveDto;
use PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs\MoveListDto;
use PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs\MovePositionDto;
use PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs\MovePositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class MovesApi extends AbstractDocumentsApi implements MovesApiInterface
{

    /**
     * Добавляет файлы для перемещение через `addMoveFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addMoveFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Move->endpoint()."/${id}".'/files', $files, [], FileDto::class);
    }
    /**
     * Создает перемещение через `createMove`.
     *
     * Шаги:
     * 1. Собирает path `entity/move` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoveDto`.
     */
    public function createMove(
        MoveDto $move,
        ?string $expand = null
    ): MoveDto {
        return $this->postDto(EntityType::Move->endpoint(), $move, compact('expand'), MoveDto::class);
    }
    /**
     * Создает перемещение пачкой через `createMoveBatch`.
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Move->endpoint().'/batch', $moves, compact('expand'), MoveDto::class);
    }
    /**
     * Создает дополнительное поле metadata для перемещение через `createMoveMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createMoveMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::Move->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает строки документа для перемещение через `createMovePosition`.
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
    ): MovePositionDto {
        return $this->postDto(EntityType::Move->endpoint()."/${id}".'/positions', $movePosition, compact('expand'), MovePositionDto::class);
    }
    /**
     * Создает строки документа для перемещение через `createMovePositions`.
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Move->endpoint()."/${id}".'/positions'.'/batch', $movePositions, compact('expand'), MovePositionDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::Move->endpoint()."/${id}", []);
    }
    /**
     * Удаляет перемещение пачкой через `deleteMoveBatch`.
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Move->endpoint().'/delete', $moves, [], DeleteResultDto::class);
    }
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
    ): void {
        $this->deleteVoid(EntityType::Move->endpoint()."/${id}".'/files'."/${fileId}", []);
    }
    /**
     * Удаляет дополнительное поле metadata для перемещение через `deleteMoveMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteMoveMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::Move->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для перемещение через `deleteMoveMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteMoveMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::Move->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Удаляет строки документа для перемещение через `deleteMovePosition`.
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
    ): void {
        $this->deleteVoid(EntityType::Move->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'));
    }
    /**
     * Удаляет строки документа для перемещение пачкой через `deleteMovePositionsBatch`.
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
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Move->endpoint()."/${id}".'/positions'.'/delete', $movePositions, [], DeleteResultDto::class);
    }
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
    ): MoveDto {
        return $this->getDto(EntityType::Move->endpoint()."/${id}", compact('expand', 'fields'), MoveDto::class);
    }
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
    ): FileListDto {
        return $this->getDto(EntityType::Move->endpoint()."/${id}".'/files', compact('limit', 'offset'), FileListDto::class);
    }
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
    ): MoveListDto {
        return $this->getDto(EntityType::Move->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), MoveListDto::class);
    }
    /**
     * Получает перемещение через `getMoveMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getMoveMetadata(
        
    ): MetadataDto {
        return $this->getDto(EntityType::Move->endpoint().'/metadata', [], MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для перемещение через `getMoveMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getMoveMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::Move->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для перемещение через `getMoveMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getMoveMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::Move->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для перемещение через `getMoveMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getMoveMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::Move->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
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
    ): MovePositionDto {
        return $this->getDto(EntityType::Move->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand', 'fields'), MovePositionDto::class);
    }
    /**
     * Получает строки документа для перемещение через `getMovePositions`.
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
    ): MovePositionListDto {
        return $this->getDto(EntityType::Move->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'search', 'expand', 'fields'), MovePositionListDto::class);
    }
    /**
     * Получает шаблон для перемещение через `getMoveTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoveDto`.
     */
    public function getMoveTemplate(
        
    ): MoveDto {
        return $this->putDto(EntityType::Move->endpoint().'/new', null, [], MoveDto::class);
    }
    /**
     * Обновляет перемещение через `updateMove`.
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
    ): MoveDto {
        return $this->putDto(EntityType::Move->endpoint()."/${id}", $move, compact('expand', 'fields'), MoveDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для перемещение через `updateMoveMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateMoveMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::Move->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для перемещение через `updateMoveMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/move/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateMoveMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::Move->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
    /**
     * Обновляет строки документа для перемещение через `updateMovePosition`.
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
    ): MovePositionDto {
        return $this->putDto(EntityType::Move->endpoint()."/${id}".'/positions'."/${positionId}", $movePosition, compact('expand', 'fields'), MovePositionDto::class);
    }
}
