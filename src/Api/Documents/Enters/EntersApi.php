<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Enters;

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
use PkmStudio\MoySkladClient\Api\Documents\Enters\Contracts\EntersApiInterface;
use PkmStudio\MoySkladClient\Api\Documents\Enters\DTOs\EnterDto;
use PkmStudio\MoySkladClient\Api\Documents\Enters\DTOs\EnterListDto;
use PkmStudio\MoySkladClient\Api\Documents\Enters\DTOs\EnterPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\Enters\DTOs\EnterPositionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class EntersApi extends AbstractDocumentsApi implements EntersApiInterface
{

    /**
     * Добавляет файлы для оприходование через `addEnterFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `FileDto`.
     */
    public function addEnterFiles(
        string $id,
        MoySkladDtoCollection $files
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Enter->endpoint()."/${id}".'/files', $files, [], FileDto::class);
    }
    /**
     * Создает оприходование через `createEnter`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EnterDto`.
     */
    public function createEnter(
        EnterDto $enter,
        ?string $expand = null
    ): EnterDto {
        return $this->postDto(EntityType::Enter->endpoint(), $enter, compact('expand'), EnterDto::class);
    }
    /**
     * Создает оприходование пачкой через `createEnterBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<EnterDto>
     */
    public function createEnterBatch(
        MoySkladDtoCollection $enters,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Enter->endpoint().'/batch', $enters, compact('expand'), EnterDto::class);
    }
    /**
     * Создает дополнительное поле metadata для оприходование через `createEnterMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createEnterMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::Enter->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Создает статус metadata для оприходование через `createEnterMetadataState`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/metadata/states` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function createEnterMetadataState(
        StateDto $state
    ): StateDto {
        return $this->postDto(EntityType::Enter->endpoint().'/metadata'.'/states', $state, [], StateDto::class);
    }
    /**
     * Создает статусы metadata для оприходование пачкой через `createEnterMetadataStatesBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/metadata/states/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createEnterMetadataStatesBatch(
        MoySkladDtoCollection $states
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Enter->endpoint().'/metadata'.'/states'.'/batch', $states, [], StateDto::class);
    }
    /**
     * Создает строки документа для оприходование через `createEnterPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EnterPositionDto`.
     */
    public function createEnterPosition(
        string $id,
        EnterPositionDto $enterPosition,
        ?string $expand = null
    ): EnterPositionDto {
        return $this->postDto(EntityType::Enter->endpoint()."/${id}".'/positions', $enterPosition, compact('expand'), EnterPositionDto::class);
    }
    /**
     * Создает строки документа для оприходование через `createEnterPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}/positions/batch` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<EnterPositionDto>
     */
    public function createEnterPositions(
        string $id,
        MoySkladDtoCollection $enterPositions,
        ?string $expand = null
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Enter->endpoint()."/${id}".'/positions'.'/batch', $enterPositions, compact('expand'), EnterPositionDto::class);
    }
    /**
     * Удаляет оприходование через `deleteEnter`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteEnter(
        string $id
    ): void {
        $this->deleteVoid(EntityType::Enter->endpoint()."/${id}", []);
    }
    /**
     * Удаляет оприходование пачкой через `deleteEnterBatch`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteEnterBatch(
        MoySkladDtoCollection $enters
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Enter->endpoint().'/delete', $enters, [], DeleteResultDto::class);
    }
    /**
     * Удаляет оприходование через `deleteEnterFile`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}/files/{fileId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteEnterFile(
        string $id,
        string $fileId
    ): void {
        $this->deleteVoid(EntityType::Enter->endpoint()."/${id}".'/files'."/${fileId}", []);
    }
    /**
     * Удаляет дополнительное поле metadata для оприходование через `deleteEnterMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteEnterMetadataAttributeById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::Enter->endpoint().'/metadata'.'/attributes'."/${id}", []);
    }
    /**
     * Удаляет статус metadata для оприходование через `deleteEnterMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteEnterMetadataStateById(
        string $id
    ): void {
        $this->deleteVoid(EntityType::Enter->endpoint().'/metadata'.'/states'."/${id}", []);
    }
    /**
     * Удаляет строки документа для оприходование через `deleteEnterPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Выполняет запрос и не ожидает тело ответа.
     */
    public function deleteEnterPosition(
        string $id,
        string $positionId
    ): void {
        $this->deleteVoid(EntityType::Enter->endpoint()."/${id}".'/positions'."/${positionId}", []);
    }
    /**
     * Удаляет строки документа для оприходование через `deleteEnterPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}/positions/delete` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MoySkladDtoCollection`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteEnterPositions(
        string $id,
        MoySkladDtoCollection $enterPositions
    ): MoySkladDtoCollection {
        return $this->postCollection(EntityType::Enter->endpoint()."/${id}".'/positions'.'/delete', $enterPositions, [], DeleteResultDto::class);
    }
    /**
     * Получает оприходование через `getEnterById`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EnterDto`.
     */
    public function getEnterById(
        string $id,
        ?string $expand = null
    ): EnterDto {
        return $this->getDto(EntityType::Enter->endpoint()."/${id}", compact('expand'), EnterDto::class);
    }
    /**
     * Получает оприходование через `getEnterFiles`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}/files` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает список файлов как `FileListDto`.
     */
    public function getEnterFiles(
        string $id,
        int $limit = 1000,
        int $offset = 0
    ): FileListDto {
        return $this->getDto(EntityType::Enter->endpoint()."/${id}".'/files', compact('limit', 'offset'), FileListDto::class);
    }
    /**
     * Получает оприходование через `getEnterList`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EnterListDto`.
     */
    public function getEnterList(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null
    ): EnterListDto {
        return $this->getDto(EntityType::Enter->endpoint(), compact('limit', 'offset', 'search', 'filter', 'expand', 'order', 'fields'), EnterListDto::class);
    }
    /**
     * Получает оприходование через `getEnterMetadata`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/metadata` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `MetadataDto`.
     */
    public function getEnterMetadata(
        ?string $expand = null
    ): MetadataDto {
        return $this->getDto(EntityType::Enter->endpoint().'/metadata', compact('expand'), MetadataDto::class);
    }
    /**
     * Получает дополнительное поле metadata для оприходование через `getEnterMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getEnterMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto {
        return $this->getDto(EntityType::Enter->endpoint().'/metadata'.'/attributes', compact('limit', 'offset'), AttributeMetaInfoListDto::class);
    }
    /**
     * Получает дополнительное поле metadata для оприходование через `getEnterMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function getEnterMetadataAttributeById(
        string $id
    ): AttributeMetaInfoDto {
        return $this->getDto(EntityType::Enter->endpoint().'/metadata'.'/attributes'."/${id}", [], AttributeMetaInfoDto::class);
    }
    /**
     * Получает статус metadata для оприходование через `getEnterMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function getEnterMetadataStateById(
        string $id
    ): StateDto {
        return $this->getDto(EntityType::Enter->endpoint().'/metadata'.'/states'."/${id}", [], StateDto::class);
    }
    /**
     * Получает оприходование через `getEnterPositionById`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EnterPositionDto`.
     */
    public function getEnterPositionById(
        string $id,
        string $positionId,
        ?string $expand = null
    ): EnterPositionDto {
        return $this->getDto(EntityType::Enter->endpoint()."/${id}".'/positions'."/${positionId}", compact('expand'), EnterPositionDto::class);
    }
    /**
     * Получает строки документа для оприходование через `getEnterPositions`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}/positions` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EnterPositionListDto`.
     */
    public function getEnterPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null
    ): EnterPositionListDto {
        return $this->getDto(EntityType::Enter->endpoint()."/${id}".'/positions', compact('limit', 'offset', 'expand'), EnterPositionListDto::class);
    }
    /**
     * Получает шаблон для оприходование через `getEnterTemplate`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/new` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EnterDto`.
     */
    public function getEnterTemplate(
        
    ): EnterDto {
        return $this->putDto(EntityType::Enter->endpoint().'/new', null, [], EnterDto::class);
    }
    /**
     * Обновляет оприходование через `updateEnter`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EnterDto`.
     */
    public function updateEnter(
        string $id,
        EnterDto $enter,
        ?string $expand = null
    ): EnterDto {
        return $this->putDto(EntityType::Enter->endpoint()."/${id}", $enter, compact('expand'), EnterDto::class);
    }
    /**
     * Обновляет дополнительное поле metadata для оприходование через `updateEnterMetadataAttributeById`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/metadata/attributes/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function updateEnterMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto {
        return $this->putDto(EntityType::Enter->endpoint().'/metadata'.'/attributes'."/${id}", $attribute, [], AttributeMetaInfoDto::class);
    }
    /**
     * Обновляет статус metadata для оприходование через `updateEnterMetadataStateById`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/metadata/states/{id}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `StateDto`.
     */
    public function updateEnterMetadataStateById(
        string $id,
        StateDto $state
    ): StateDto {
        return $this->putDto(EntityType::Enter->endpoint().'/metadata'.'/states'."/${id}", $state, [], StateDto::class);
    }
    /**
     * Обновляет строки документа для оприходование через `updateEnterPosition`.
     *
     * Шаги:
     * 1. Собирает path `entity/enter/{id}/positions/{positionId}` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `EnterPositionDto`.
     */
    public function updateEnterPosition(
        string $id,
        string $positionId,
        EnterPositionDto $enterPosition,
        ?string $expand = null
    ): EnterPositionDto {
        return $this->putDto(EntityType::Enter->endpoint()."/${id}".'/positions'."/${positionId}", $enterPosition, compact('expand'), EnterPositionDto::class);
    }
}
