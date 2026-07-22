<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Projects` из Remap 1.2.
 */
final readonly class ProjectsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать проект.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/project` через Laravel transport.
     * 5. Возвращает ответ как `ProjectDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Project`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProjectDto
     */
    public function createProject(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProjectDto
    {
        $response = $this->operation(
            'createProject',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProjectDto::class, $response);
    }

    /**
     * Создать доп. поле проекта.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/project/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createProjectMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createProjectMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать или изменить проекты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/project/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Project`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createProjectsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createProjectsBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить проект.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/project/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteProject(string $id): array
    {
        $response = $this->operation(
            'deleteProject',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить доп. поле проекта.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/project/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteProjectMetadataAttribute(string $id): array
    {
        $response = $this->operation(
            'deleteProjectMetadataAttribute',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить проекты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/project/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Project`.
     * @return DeleteRowResultDto
     */
    public function deleteProjectsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteProjectsBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить проект по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/project/{id}` через Laravel transport.
     * 4. Возвращает ответ как `ProjectDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProjectDto
     */
    public function getProjectById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProjectDto
    {
        $response = $this->operation(
            'getProjectById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProjectDto::class, $response);
    }

    /**
     * Получить метаданные проектов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/project/metadata` через Laravel transport.
     * 4. Возвращает ответ как `MetadataDto`.
     *
     * @return MetadataDto
     */
    public function getProjectMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto
    {
        $response = $this->operation(
            'getProjectMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto::class, $response);
    }

    /**
     * Получить доп. поле проекта по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/project/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getProjectMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getProjectMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Получить доп. поля проектов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/project/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @return AttributeMetaInfoListDto
     */
    public function getProjectMetadataAttributes(): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getProjectMetadataAttributes',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Получить список проектов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/project` через Laravel transport.
     * 4. Возвращает ответ как `ProjectListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return ProjectListDto
     */
    public function getProjects(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProjectListDto
    {
        $response = $this->operation(
            'getProjects',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProjectListDto::class, $response);
    }

    /**
     * Обновить проект.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/project/{id}` через Laravel transport.
     * 5. Возвращает ответ как `ProjectDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Project`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProjectDto
     */
    public function updateProject(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProjectDto
    {
        $response = $this->operation(
            'updateProject',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProjectDto::class, $response);
    }

    /**
     * Обновить доп. поле проекта.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/project/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/project/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateProjectMetadataAttribute(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateProjectMetadataAttribute',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

}
