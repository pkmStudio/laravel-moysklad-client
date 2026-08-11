<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\Contracts\TasksApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskNoteDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskNoteFileDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs\TaskNoteListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\Filters\TaskFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\TasksApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new TasksApi($this->client);
});

it('gets tasks using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/task', [
        'rows' => [['id' => 'task-1', 'description' => 'Позвонить', 'done' => false]],
    ]);

    $result = $this->api->getTasks(
        limit: 100,
        filter: TaskFilter::make()->assignee('https://example.test/employee')->done(false)->stateName('Звонок'),
        expand: 'assignee,state',
    );

    expect($result)->toBeInstanceOf(TaskListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(TaskDto::class);
    expect($result->rows->all()[0]->description)->toBe('Позвонить');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/task',
        'payload' => [
            'limit' => 100,
            'offset' => 0,
            'filter' => 'assignee=https://example.test/employee;done=false;state.name=Звонок',
            'expand' => 'assignee,state',
        ],
    ]);
});

it('hydrates the task dto shape without losing unknown fields', function () {
    $task = TaskDto::fromArray([
        'description' => 'Позвонить',
        'done' => false,
        'assignee' => ['meta' => ['href' => 'https://example.test/employee']],
        'notes' => ['rows' => [[
            'id' => 'note-1',
            'text' => 'Комментарий',
            'files' => ['rows' => [[
                'id' => 'file-1',
                'filename' => 'note.txt',
                'size' => 42,
            ]]],
        ]]],
        'unknownField' => 'kept',
    ]);

    expect($task->done)->toBeFalse();
    expect($task->assignee['meta']['href'])->toBe('https://example.test/employee');
    expect($task->notes?->rows->all()[0])->toBeInstanceOf(TaskNoteDto::class);
    expect($task->notes?->rows->all()[0]->files?->rows->all()[0])->toBeInstanceOf(TaskNoteFileDto::class);
    expect($task->toArray()['unknownField'])->toBe('kept');
});

it('supports task crud routes', function () {
    $this->client->willRespond('GET', 'entity/task/task-1', ['id' => 'task-1', 'description' => 'Позвонить']);
    $this->client->willRespond('POST', 'entity/task', ['id' => 'task-1', 'description' => 'Позвонить']);
    $this->client->willRespond('PUT', 'entity/task/task-1', ['id' => 'task-1', 'description' => 'Написать']);

    $found = $this->api->getTaskById('task-1');
    $created = $this->api->createTask(new TaskDto(description: 'Позвонить'));
    $updated = $this->api->updateTask('task-1', new TaskDto(description: 'Написать'));
    $this->api->deleteTask('task-1');

    expect($found)->toBeInstanceOf(TaskDto::class);
    expect($created->description)->toBe('Позвонить');
    expect($updated->description)->toBe('Написать');
    expect($this->client->calls)->toContain(
        ['method' => 'DELETE', 'uri' => 'entity/task/task-1', 'payload' => []],
    );
});

it('supports task batch routes', function () {
    $this->client->willRespond('POST', 'entity/task/batch', [
        ['id' => 'task-1', 'description' => 'Позвонить'],
    ]);
    $this->client->willRespond('POST', 'entity/task/delete', [
        ['meta' => ['href' => 'https://example.test/task-1', 'type' => 'task']],
    ]);

    $created = $this->api->createTasksBatch(new MoySkladDtoCollection([
        new TaskDto(description: 'Позвонить'),
    ]));
    $deleted = $this->api->deleteTasksBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/task-1', type: 'task')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(TaskDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('supports task metadata state routes', function () {
    $this->client->willRespond('GET', 'entity/task/metadata', [
        'states' => [['id' => 'state-1', 'name' => 'Звонок', 'entityType' => 'task']],
    ]);
    $this->client->willRespond('POST', 'entity/task/metadata/states', [
        'id' => 'state-1',
        'name' => 'Звонок',
        'entityType' => 'task',
    ]);
    $this->client->willRespond('POST', 'entity/task/metadata/states/batch', [
        ['id' => 'state-1', 'name' => 'Звонок', 'entityType' => 'task'],
    ]);
    $this->client->willRespond('PUT', 'entity/task/metadata/states/state-1', [
        'id' => 'state-1',
        'name' => 'Встреча',
        'entityType' => 'task',
    ]);

    $metadata = $this->api->getTaskMetadata();
    $created = $this->api->createTaskMetadataStates(new StateDto(name: 'Звонок', color: 10667543));
    $batch = $this->api->createTaskMetadataStatesBatch(new MoySkladDtoCollection([
        new StateDto(name: 'Звонок', color: 10667543),
    ]));
    $updated = $this->api->updateTaskMetadataStateById('state-1', new StateDto(name: 'Встреча'));
    $this->api->deleteTaskMetadataStateById('state-1');

    expect($metadata)->toBeInstanceOf(MetadataDto::class);
    expect($created)->toBeInstanceOf(StateDto::class);
    expect($batch->all()[0])->toBeInstanceOf(StateDto::class);
    expect($updated->name)->toBe('Встреча');
    expect($this->client->calls)->toContain(
        ['method' => 'DELETE', 'uri' => 'entity/task/metadata/states/state-1', 'payload' => []],
    );
});

it('supports task note routes', function () {
    $this->client->willRespond('GET', 'entity/task/task-1/notes', [
        'rows' => [['id' => 'note-1', 'text' => 'Комментарий']],
    ]);
    $this->client->willRespond('POST', 'entity/task/task-1/notes', [
        'id' => 'note-1',
        'text' => 'Комментарий',
    ]);
    $this->client->willRespond('POST', 'entity/task/task-1/notes/batch', [
        ['id' => 'note-1', 'text' => 'Комментарий'],
    ]);
    $this->client->willRespond('GET', 'entity/task/task-1/notes/note-1', [
        'id' => 'note-1',
        'text' => 'Комментарий',
    ]);
    $this->client->willRespond('PUT', 'entity/task/task-1/notes/note-1', [
        'id' => 'note-1',
        'text' => 'Новый комментарий',
    ]);

    $list = $this->api->getTaskNotes(
        'task-1',
        updatedBy: 'employee-1',
        updatedFrom: '2026-01-01 00:00:00',
        updatedTo: '2026-01-31 23:59:59',
    );
    $created = $this->api->createTaskNote('task-1', new TaskNoteDto(text: 'Комментарий'));
    $batch = $this->api->createTaskNotesBatch('task-1', new MoySkladDtoCollection([
        new TaskNoteDto(text: 'Комментарий'),
    ]));
    $found = $this->api->getTaskNoteById('task-1', 'note-1');
    $updated = $this->api->updateTaskNote('task-1', 'note-1', new TaskNoteDto(text: 'Новый комментарий'));
    $this->api->deleteTaskNote('task-1', 'note-1');
    $this->api->deleteTaskNotesBatch('task-1', new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/note-1', type: 'tasknote')),
    ]));

    expect($list)->toBeInstanceOf(TaskNoteListDto::class);
    expect($created)->toBeInstanceOf(TaskNoteDto::class);
    expect($batch->all()[0])->toBeInstanceOf(TaskNoteDto::class);
    expect($found->text)->toBe('Комментарий');
    expect($updated->text)->toBe('Новый комментарий');
    expect($this->client->calls)->toContain(
        ['method' => 'POST', 'uri' => 'entity/task/task-1/notes/delete', 'payload' => [
            ['meta' => ['href' => 'https://example.test/note-1', 'type' => 'tasknote']],
        ]],
    );
});

it('exposes tasks api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->tasksApi())->toBeInstanceOf(TasksApi::class);
    expect($sdk->tasksApi())->toBeInstanceOf(TasksApiInterface::class);
});
