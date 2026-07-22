<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Tasks` из Remap 1.2.
 */
final readonly class TasksEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать задачу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/task` через Laravel transport.
     * 5. Возвращает ответ как `TaskDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Task`.
     * @param string|null $expand Query-параметр `expand`.
     * @return TaskDto
     */
    public function createTask(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\TaskDto
    {
        $response = $this->operation(
            'createTask',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\TaskDto::class, $response);
    }

    /**
     * Создать или изменить типы задач.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/metadata/states`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/task/metadata/states` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function createTaskMetadataStates(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'createTaskMetadataStates',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Массовое создание и обновление типов задач.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/metadata/states/batch`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/task/metadata/states/batch` через Laravel transport.
     * 5. Возвращает ответ как `StateRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateRowResultDto
     */
    public function createTaskMetadataStatesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto
    {
        $response = $this->operation(
            'createTaskMetadataStatesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto::class, $response);
    }

    /**
     * Создать комментарий Задачи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/{id}/notes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/task/{id}/notes` через Laravel transport.
     * 5. Возвращает ответ как `TaskNoteDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `TaskNote`.
     * @return TaskNoteDto
     */
    public function createTaskNote(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\TaskNoteDto
    {
        $response = $this->operation(
            'createTaskNote',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\TaskNoteDto::class, $response);
    }

    /**
     * Создать комментарии Задачи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/{id}/notes/batch`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/task/{id}/notes/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `TaskNote`.
     * @return BatchResponseEntityDto
     */
    public function createTaskNotesBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createTaskNotesBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать или изменить задачи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/task/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Task`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createTasksBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createTasksBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить задачу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/task/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteTask(string $id): array
    {
        $response = $this->operation(
            'deleteTask',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить тип задачи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/task/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteTaskMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteTaskMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить комментарий к Задаче.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/{id}/notes/{noteId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/task/{id}/notes/{noteId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $noteId Path-параметр `noteId`.
     * @return array<string, mixed>
     */
    public function deleteTaskNote(string $id, string $noteId): array
    {
        $response = $this->operation(
            'deleteTaskNote',
            path: ['id' => $id, 'noteId' => $noteId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить комментарии к Задаче.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/{id}/notes/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/task/{id}/notes/delete` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `TaskNote`.
     * @return array<string, mixed>
     */
    public function deleteTaskNotesBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'deleteTaskNotesBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить задачи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/task/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Task`.
     * @return DeleteRowResultDto
     */
    public function deleteTasksBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteTasksBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить задачу по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/task/{id}` через Laravel transport.
     * 4. Возвращает ответ как `TaskDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return TaskDto
     */
    public function getTaskById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\TaskDto
    {
        $response = $this->operation(
            'getTaskById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\TaskDto::class, $response);
    }

    /**
     * Получить метаданные задач.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/task/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @return DocumentMetadataDto
     */
    public function getTaskMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getTaskMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Получить комментарий к Задаче по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/{id}/notes/{noteId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/task/{id}/notes/{noteId}` через Laravel transport.
     * 4. Возвращает ответ как `TaskNoteDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $noteId Path-параметр `noteId`.
     * @return TaskNoteDto
     */
    public function getTaskNoteById(string $id, string $noteId): \PkmStudio\MoySkladClient\DTOs\Generated\TaskNoteDto
    {
        $response = $this->operation(
            'getTaskNoteById',
            path: ['id' => $id, 'noteId' => $noteId],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\TaskNoteDto::class, $response);
    }

    /**
     * Получить комментарии Задачи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/{id}/notes`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/task/{id}/notes` через Laravel transport.
     * 4. Возвращает ответ как `TaskNoteListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return TaskNoteListDto
     */
    public function getTaskNotes(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\TaskNoteListDto
    {
        $response = $this->operation(
            'getTaskNotes',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\TaskNoteListDto::class, $response);
    }

    /**
     * Получить список задач.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task`.
     * 2. собирает query-параметры: `limit`, `offset`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/task` через Laravel transport.
     * 4. Возвращает ответ как `TaskListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return TaskListDto
     */
    public function getTasks(int $limit = 1000, int $offset = 0, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\TaskListDto
    {
        $response = $this->operation(
            'getTasks',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\TaskListDto::class, $response);
    }

    /**
     * Обновить задачу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/task/{id}` через Laravel transport.
     * 5. Возвращает ответ как `TaskDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Task`.
     * @param string|null $expand Query-параметр `expand`.
     * @return TaskDto
     */
    public function updateTask(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\TaskDto
    {
        $response = $this->operation(
            'updateTask',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\TaskDto::class, $response);
    }

    /**
     * Обновить тип задачи.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/task/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateTaskMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateTaskMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Обновить комментарий к Задаче.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/task/{id}/notes/{noteId}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/task/{id}/notes/{noteId}` через Laravel transport.
     * 5. Возвращает ответ как `TaskNoteDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $noteId Path-параметр `noteId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `TaskNote`.
     * @return TaskNoteDto
     */
    public function updateTaskNote(string $id, string $noteId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\TaskNoteDto
    {
        $response = $this->operation(
            'updateTaskNote',
            path: ['id' => $id, 'noteId' => $noteId],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\TaskNoteDto::class, $response);
    }

}
