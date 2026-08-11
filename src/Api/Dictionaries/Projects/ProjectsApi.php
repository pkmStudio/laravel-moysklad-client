<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Projects;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Projects\Contracts\ProjectsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Projects\DTOs\ProjectDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Projects\DTOs\ProjectListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ProjectsApi implements ProjectsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список проектов.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/project` через Laravel transport.
     * 3. Возвращает ответ как `ProjectListDto`.
     */
    public function getProjects(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ProjectListDto {
        return ProjectListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Project->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает проект.
     *
     * Шаги:
     * 1. Принимает `ProjectDto` с названием проекта.
     * 2. Выполняет `POST entity/project`.
     * 3. Возвращает созданный проект как `ProjectDto`.
     */
    public function createProject(ProjectDto $project, ?string $expand = null): ProjectDto
    {
        return ProjectDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Project->endpoint(),
            $project,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет проекты пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `ProjectDto`.
     * 2. Выполняет `POST entity/project/batch`.
     * 3. Возвращает результат как коллекцию `ProjectDto`.
     *
     * @param MoySkladDtoCollection<ProjectDto> $projects
     * @return MoySkladDtoCollection<ProjectDto>
     */
    public function createProjectsBatch(MoySkladDtoCollection $projects, ?string $expand = null): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(ProjectDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Project->endpoint().'/batch',
            $projects,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает проект по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/project/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `ProjectDto`.
     */
    public function getProjectById(string $id, ?string $expand = null): ProjectDto
    {
        return ProjectDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Project->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет проект по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/project/{id}`.
     * 2. Сериализует `ProjectDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `ProjectDto`.
     */
    public function updateProject(string $id, ProjectDto $project, ?string $expand = null): ProjectDto
    {
        return ProjectDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Project->endpoint()."/{$id}",
            $project,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет проект по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/project/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProject(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Project->endpoint()."/{$id}"));
    }

    /**
     * Удаляет проекты пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых проектов.
     * 2. Выполняет `POST entity/project/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<ProjectDto> $projects
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProjectsBatch(MoySkladDtoCollection $projects): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Project->endpoint().'/delete',
            $projects,
        ))->array());
    }

    /**
     * Получает metadata проектов.
     *
     * Шаги:
     * 1. Выполняет `GET entity/project/metadata`.
     * 2. Гидратирует metadata проекта.
     * 3. Возвращает `MetadataDto`.
     */
    public function getProjectMetadata(): MetadataDto
    {
        return MetadataDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Project->endpoint().'/metadata',
        ))->array());
    }

    /**
     * Получает metadata доп. полей проектов.
     *
     * Шаги:
     * 1. Выполняет `GET entity/project/metadata/attributes`.
     * 2. Гидратирует список описаний доп. полей.
     * 3. Возвращает `AttributeMetaInfoListDto`.
     */
    public function getProjectMetadataAttributes(): AttributeMetaInfoListDto
    {
        return AttributeMetaInfoListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Project->endpoint().'/metadata/attributes',
        ))->array());
    }

    /**
     * Создает metadata доп. поле проекта.
     *
     * Шаги:
     * 1. Принимает `AttributeMetaInfoDto`.
     * 2. Выполняет `POST entity/project/metadata/attributes`.
     * 3. Возвращает созданное описание поля.
     */
    public function createProjectMetadataAttribute(AttributeMetaInfoDto $attribute): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Project->endpoint().'/metadata/attributes',
            $attribute,
        ))->array());
    }

    /**
     * Получает metadata доп. поле проекта по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/project/metadata/attributes/{id}`.
     * 2. Выполняет GET-запрос.
     * 3. Возвращает описание поля как `AttributeMetaInfoDto`.
     */
    public function getProjectMetadataAttributeById(string $id): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Project->endpoint()."/metadata/attributes/{$id}",
        ))->array());
    }

    /**
     * Обновляет metadata доп. поле проекта.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/project/metadata/attributes/{id}`.
     * 2. Сериализует `AttributeMetaInfoDto`.
     * 3. Возвращает обновленное описание поля как `AttributeMetaInfoDto`.
     */
    public function updateProjectMetadataAttribute(string $id, AttributeMetaInfoDto $attribute): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Project->endpoint()."/metadata/attributes/{$id}",
            $attribute,
        ))->array());
    }

    /**
     * Удаляет metadata доп. поле проекта.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/project/metadata/attributes/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProjectMetadataAttribute(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Project->endpoint()."/metadata/attributes/{$id}",
        ));
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    private function query(array $query): array
    {
        return array_filter(array_map(
            static fn (mixed $value): mixed => $value instanceof \Stringable ? (string) $value : $value,
            $query,
        ), static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}
