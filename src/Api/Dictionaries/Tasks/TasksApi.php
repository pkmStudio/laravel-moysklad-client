<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Tasks;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\Contracts\TasksApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskNoteDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskNoteListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class TasksApi implements TasksApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список задач.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/task` через Laravel transport.
     * 3. Возвращает ответ как `TaskListDto`.
     */
    public function getTasks(
        int $limit = 1000,
        int $offset = 0,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): TaskListDto {
        return TaskListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Task->endpoint(),
            $this->query(compact('limit', 'offset', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает задачу.
     *
     * Шаги:
     * 1. Принимает `TaskDto` с описанием и ответственным сотрудником.
     * 2. Выполняет `POST entity/task`.
     * 3. Возвращает созданную задачу как `TaskDto`.
     */
    public function createTask(TaskDto $task, ?string $expand = null): TaskDto
    {
        return TaskDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Task->endpoint(),
            $task,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет задачи пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `TaskDto`.
     * 2. Выполняет `POST entity/task/batch`.
     * 3. Возвращает результат как коллекцию `TaskDto`.
     *
     * @param MoySkladDtoCollection<TaskDto> $tasks
     * @return MoySkladDtoCollection<TaskDto>
     */
    public function createTasksBatch(MoySkladDtoCollection $tasks, ?string $expand = null): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(TaskDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Task->endpoint().'/batch',
            $tasks,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает задачу по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/task/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `TaskDto`.
     */
    public function getTaskById(string $id, ?string $expand = null): TaskDto
    {
        return TaskDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Task->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет задачу по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/task/{id}`.
     * 2. Сериализует `TaskDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `TaskDto`.
     */
    public function updateTask(string $id, TaskDto $task, ?string $expand = null): TaskDto
    {
        return TaskDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Task->endpoint()."/{$id}",
            $task,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет задачу по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/task/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteTask(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Task->endpoint()."/{$id}"));
    }

    /**
     * Удаляет задачи пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых задач.
     * 2. Выполняет `POST entity/task/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<TaskDto> $tasks
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteTasksBatch(MoySkladDtoCollection $tasks): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Task->endpoint().'/delete',
            $tasks,
        ))->array());
    }

    /**
     * Получает metadata задач.
     *
     * Шаги:
     * 1. Выполняет `GET entity/task/metadata`.
     * 2. Гидратирует metadata и типы задач.
     * 3. Возвращает `MetadataDto`.
     */
    public function getTaskMetadata(): MetadataDto
    {
        return MetadataDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Task->endpoint().'/metadata',
        ))->array());
    }

    /**
     * Создает тип задачи.
     *
     * Шаги:
     * 1. Принимает `StateDto` с названием и цветом типа задачи.
     * 2. Выполняет `POST entity/task/metadata/states`.
     * 3. Возвращает созданный тип задачи как `StateDto`.
     */
    public function createTaskMetadataStates(StateDto $state): StateDto
    {
        return StateDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Task->endpoint().'/metadata/states',
            $state,
        ))->array());
    }

    /**
     * Создает или обновляет типы задач пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `StateDto`.
     * 2. Выполняет `POST entity/task/metadata/states/batch`.
     * 3. Возвращает результат как коллекцию `StateDto`.
     *
     * @param MoySkladDtoCollection<StateDto> $states
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createTaskMetadataStatesBatch(MoySkladDtoCollection $states): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(StateDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Task->endpoint().'/metadata/states/batch',
            $states,
        ))->array());
    }

    /**
     * Обновляет тип задачи по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/task/metadata/states/{id}`.
     * 2. Сериализует `StateDto`.
     * 3. Возвращает обновленный тип задачи как `StateDto`.
     */
    public function updateTaskMetadataStateById(string $id, StateDto $state): StateDto
    {
        return StateDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Task->endpoint()."/metadata/states/{$id}",
            $state,
        ))->array());
    }

    /**
     * Удаляет тип задачи по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/task/metadata/states/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteTaskMetadataStateById(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Task->endpoint()."/metadata/states/{$id}",
        ));
    }

    /**
     * Получает комментарии задачи.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/task/{id}/notes`.
     * 2. Передает параметры пагинации и фильтры обновления.
     * 3. Возвращает список комментариев как `TaskNoteListDto`.
     */
    public function getTaskNotes(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $updatedBy = null,
        ?string $updatedFrom = null,
        ?string $updatedTo = null,
    ): TaskNoteListDto {
        return TaskNoteListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Task->endpoint()."/{$id}/notes",
            $this->query(compact('limit', 'offset', 'updatedBy', 'updatedFrom', 'updatedTo')),
        ))->array());
    }

    /**
     * Создает комментарий задачи.
     *
     * Шаги:
     * 1. Принимает `TaskNoteDto` с текстом комментария.
     * 2. Выполняет `POST entity/task/{id}/notes`.
     * 3. Возвращает созданный комментарий как `TaskNoteDto`.
     */
    public function createTaskNote(string $id, TaskNoteDto $note): TaskNoteDto
    {
        return TaskNoteDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Task->endpoint()."/{$id}/notes",
            $note,
        ))->array());
    }

    /**
     * Создает комментарии задачи пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `TaskNoteDto`.
     * 2. Выполняет `POST entity/task/{id}/notes/batch`.
     * 3. Возвращает результат как коллекцию `TaskNoteDto`.
     *
     * @param MoySkladDtoCollection<TaskNoteDto> $notes
     * @return MoySkladDtoCollection<TaskNoteDto>
     */
    public function createTaskNotesBatch(string $id, MoySkladDtoCollection $notes): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(TaskNoteDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Task->endpoint()."/{$id}/notes/batch",
            $notes,
        ))->array());
    }

    /**
     * Получает комментарий задачи по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$noteId` в URI комментария.
     * 2. Выполняет GET-запрос.
     * 3. Возвращает комментарий как `TaskNoteDto`.
     */
    public function getTaskNoteById(string $id, string $noteId): TaskNoteDto
    {
        return TaskNoteDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Task->endpoint()."/{$id}/notes/{$noteId}",
        ))->array());
    }

    /**
     * Обновляет комментарий задачи.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$noteId` в URI комментария.
     * 2. Сериализует `TaskNoteDto`.
     * 3. Возвращает обновленный комментарий как `TaskNoteDto`.
     */
    public function updateTaskNote(string $id, string $noteId, TaskNoteDto $note): TaskNoteDto
    {
        return TaskNoteDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Task->endpoint()."/{$id}/notes/{$noteId}",
            $note,
        ))->array());
    }

    /**
     * Удаляет комментарий задачи.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$noteId` в URI комментария.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteTaskNote(string $id, string $noteId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Task->endpoint()."/{$id}/notes/{$noteId}",
        ));
    }

    /**
     * Удаляет комментарии задачи пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию комментариев или meta-ссылок удаляемых комментариев.
     * 2. Выполняет `POST entity/task/{id}/notes/delete`.
     * 3. Не возвращает тело ответа.
     *
     * @param MoySkladDtoCollection<TaskNoteDto> $notes
     */
    public function deleteTaskNotesBatch(string $id, MoySkladDtoCollection $notes): void
    {
        $this->client->send(MoySkladRequest::post(
            EntityType::Task->endpoint()."/{$id}/notes/delete",
            $notes,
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
