<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskNoteDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskNoteListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/tasks`.
 */
interface TasksApiInterface extends MoySkladApiInterface
{
    public function getTasks(
        int $limit = 1000,
        int $offset = 0,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): TaskListDto;

    public function createTask(TaskDto $task, ?string $expand = null): TaskDto;

    /**
     * @param MoySkladDtoCollection<TaskDto> $tasks
     * @return MoySkladDtoCollection<TaskDto>
     */
    public function createTasksBatch(MoySkladDtoCollection $tasks, ?string $expand = null): MoySkladDtoCollection;

    public function getTaskById(string $id, ?string $expand = null): TaskDto;

    public function updateTask(string $id, TaskDto $task, ?string $expand = null): TaskDto;

    public function deleteTask(string $id): void;

    /**
     * @param MoySkladDtoCollection<TaskDto> $tasks
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteTasksBatch(MoySkladDtoCollection $tasks): MoySkladDtoCollection;

    public function getTaskMetadata(): MetadataDto;

    public function createTaskMetadataStates(StateDto $state): StateDto;

    /**
     * @param MoySkladDtoCollection<StateDto> $states
     * @return MoySkladDtoCollection<StateDto>
     */
    public function createTaskMetadataStatesBatch(MoySkladDtoCollection $states): MoySkladDtoCollection;

    public function updateTaskMetadataStateById(string $id, StateDto $state): StateDto;

    public function deleteTaskMetadataStateById(string $id): void;

    public function getTaskNotes(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $updatedBy = null,
        ?string $updatedFrom = null,
        ?string $updatedTo = null,
    ): TaskNoteListDto;

    public function createTaskNote(string $id, TaskNoteDto $note): TaskNoteDto;

    /**
     * @param MoySkladDtoCollection<TaskNoteDto> $notes
     * @return MoySkladDtoCollection<TaskNoteDto>
     */
    public function createTaskNotesBatch(string $id, MoySkladDtoCollection $notes): MoySkladDtoCollection;

    public function getTaskNoteById(string $id, string $noteId): TaskNoteDto;

    public function updateTaskNote(string $id, string $noteId, TaskNoteDto $note): TaskNoteDto;

    public function deleteTaskNote(string $id, string $noteId): void;

    /**
     * @param MoySkladDtoCollection<TaskNoteDto> $notes
     */
    public function deleteTaskNotesBatch(string $id, MoySkladDtoCollection $notes): void;
}
