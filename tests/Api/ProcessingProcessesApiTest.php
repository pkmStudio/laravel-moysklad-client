<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\Contracts\ProcessingProcessesApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\DTOs\ProcessingProcessDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\DTOs\ProcessingProcessListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\DTOs\ProcessingProcessPositionDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\DTOs\ProcessingProcessPositionListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\Filters\ProcessingProcessFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\ProcessingProcessesApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ProcessingProcessesApi($this->client);
});

it('gets processing processes using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/processingprocess', [
        'rows' => [['id' => 'process-1', 'name' => 'Основной техпроцесс']],
    ]);

    $result = $this->api->getProcessingProcesses(
        limit: 100,
        filter: ProcessingProcessFilter::make()->name('Основной техпроцесс')->archived(false),
        expand: 'positions',
    );

    expect($result)->toBeInstanceOf(ProcessingProcessListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ProcessingProcessDto::class);
    expect($result->rows->all()[0]->name)->toBe('Основной техпроцесс');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/processingprocess',
        'payload' => [
            'limit' => 100,
            'offset' => 0,
            'filter' => 'name=Основной техпроцесс;archived=false',
            'expand' => 'positions',
        ],
    ]);
});

it('hydrates the processing process dto shape without losing unknown fields', function () {
    $process = ProcessingProcessDto::fromArray([
        'name' => 'Основной техпроцесс',
        'description' => 'Описание',
        'positions' => ['rows' => [['id' => 'position-1', 'processingstage' => ['meta' => ['href' => 'https://example.test/stage']]]]],
        'unknownField' => 'kept',
    ]);

    expect($process->description)->toBe('Описание');
    expect($process->positions?->rows->all()[0])->toBeInstanceOf(ProcessingProcessPositionDto::class);
    expect($process->positions?->rows->all()[0]->processingstage['meta']['href'])->toBe('https://example.test/stage');
    expect($process->toArray()['unknownField'])->toBe('kept');
});

it('supports processing process crud routes', function () {
    $this->client->willRespond('GET', 'entity/processingprocess/process-1', ['id' => 'process-1', 'name' => 'Техпроцесс']);
    $this->client->willRespond('POST', 'entity/processingprocess', ['id' => 'process-1', 'name' => 'Техпроцесс']);
    $this->client->willRespond('PUT', 'entity/processingprocess/process-1', ['id' => 'process-1', 'name' => 'Новый техпроцесс']);

    $found = $this->api->getProcessingProcessById('process-1');
    $created = $this->api->createProcessingProcess(new ProcessingProcessDto(name: 'Техпроцесс'));
    $updated = $this->api->updateProcessingProcess('process-1', new ProcessingProcessDto(name: 'Новый техпроцесс'));
    $this->api->deleteProcessingProcess('process-1');

    expect($found)->toBeInstanceOf(ProcessingProcessDto::class);
    expect($created->name)->toBe('Техпроцесс');
    expect($updated->name)->toBe('Новый техпроцесс');
    expect($this->client->calls)->toContain(
        ['method' => 'DELETE', 'uri' => 'entity/processingprocess/process-1', 'payload' => []],
    );
});

it('supports processing process batch routes', function () {
    $this->client->willRespond('POST', 'entity/processingprocess/batch', [
        ['id' => 'process-1', 'name' => 'Техпроцесс'],
    ]);
    $this->client->willRespond('POST', 'entity/processingprocess/delete', [
        ['meta' => ['href' => 'https://example.test/process-1', 'type' => 'processingprocess']],
    ]);

    $created = $this->api->createProcessingProcessesBatch(new MoySkladDtoCollection([
        new ProcessingProcessDto(name: 'Техпроцесс'),
    ]));
    $deleted = $this->api->deleteProcessingProcessesBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/process-1', type: 'processingprocess')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(ProcessingProcessDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('supports processing process position routes', function () {
    $this->client->willRespond('GET', 'entity/processingprocess/process-1/positions', [
        'rows' => [['id' => 'position-1', 'processingstage' => ['meta' => ['href' => 'https://example.test/stage']]]],
    ]);
    $this->client->willRespond('POST', 'entity/processingprocess/process-1/positions', [
        'id' => 'position-1',
        'processingstage' => ['meta' => ['href' => 'https://example.test/stage']],
    ]);
    $this->client->willRespond('POST', 'entity/processingprocess/process-1/positions/batch', [
        ['id' => 'position-1'],
    ]);
    $this->client->willRespond('GET', 'entity/processingprocess/process-1/positions/position-1', [
        'id' => 'position-1',
    ]);
    $this->client->willRespond('PUT', 'entity/processingprocess/process-1/positions/position-1', [
        'id' => 'position-1',
        'nextPositions' => [['processingstage' => ['meta' => ['href' => 'https://example.test/next']]]],
    ]);
    $this->client->willRespond('POST', 'entity/processingprocess/process-1/positions/delete', [
        ['meta' => ['href' => 'https://example.test/position-1', 'type' => 'processingprocessposition']],
    ]);

    $list = $this->api->getProcessingProcessPositions('process-1', limit: 100, expand: 'processingstage');
    $created = $this->api->createProcessingProcessPosition('process-1', new ProcessingProcessPositionDto(
        processingstage: ['meta' => ['href' => 'https://example.test/stage']],
    ));
    $batch = $this->api->createProcessingProcessPositions('process-1', new MoySkladDtoCollection([
        new ProcessingProcessPositionDto(id: 'position-1'),
    ]));
    $found = $this->api->getProcessingProcessPositionById('process-1', 'position-1');
    $updated = $this->api->updateProcessingProcessPosition('process-1', 'position-1', new ProcessingProcessPositionDto(
        nextPositions: [['processingstage' => ['meta' => ['href' => 'https://example.test/next']]]],
    ));
    $this->api->deleteProcessingProcessPosition('process-1', 'position-1');
    $deleted = $this->api->deleteProcessingProcessPositionsBatch('process-1', new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/position-1', type: 'processingprocessposition')),
    ]));

    expect($list)->toBeInstanceOf(ProcessingProcessPositionListDto::class);
    expect($created)->toBeInstanceOf(ProcessingProcessPositionDto::class);
    expect($batch->all()[0])->toBeInstanceOf(ProcessingProcessPositionDto::class);
    expect($found)->toBeInstanceOf(ProcessingProcessPositionDto::class);
    expect($updated->nextPositions[0]['processingstage']['meta']['href'])->toBe('https://example.test/next');
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('exposes processing processes api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->processingProcessesApi())->toBeInstanceOf(ProcessingProcessesApi::class);
    expect($sdk->processingProcessesApi())->toBeInstanceOf(ProcessingProcessesApiInterface::class);
});
