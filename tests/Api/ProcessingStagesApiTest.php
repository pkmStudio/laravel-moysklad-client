<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\Contracts\ProcessingStagesApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\DTOs\ProcessingStageDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\DTOs\ProcessingStageListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\Filters\ProcessingStageFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\ProcessingStagesApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ProcessingStagesApi($this->client);
});

it('gets processing stages using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/processingstage', [
        'rows' => [['id' => 'stage-1', 'name' => 'Подготовка', 'standardHourCost' => 100]],
    ]);

    $result = $this->api->getProcessingStages(
        limit: 100,
        filter: ProcessingStageFilter::make()->name('Подготовка')->archived(false),
        expand: 'performers',
    );

    expect($result)->toBeInstanceOf(ProcessingStageListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ProcessingStageDto::class);
    expect($result->rows->all()[0]->standardHourCost)->toBe(100.0);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/processingstage',
        'payload' => [
            'limit' => 100,
            'offset' => 0,
            'filter' => 'name=Подготовка;archived=false',
            'expand' => 'performers',
        ],
    ]);
});

it('hydrates the processing stage dto shape without losing unknown fields', function () {
    $stage = ProcessingStageDto::fromArray([
        'name' => 'Подготовка',
        'allPerformers' => true,
        'distributionRequired' => false,
        'performers' => [['meta' => ['href' => 'https://example.test/employee']]],
        'materialStore' => ['meta' => ['href' => 'https://example.test/store']],
        'unknownField' => 'kept',
    ]);

    expect($stage->allPerformers)->toBeTrue();
    expect($stage->distributionRequired)->toBeFalse();
    expect($stage->performers[0]['meta']['href'])->toBe('https://example.test/employee');
    expect($stage->materialStore['meta']['href'])->toBe('https://example.test/store');
    expect($stage->toArray()['unknownField'])->toBe('kept');
});

it('supports processing stage crud routes', function () {
    $this->client->willRespond('GET', 'entity/processingstage/stage-1', ['id' => 'stage-1', 'name' => 'Подготовка']);
    $this->client->willRespond('POST', 'entity/processingstage', ['id' => 'stage-1', 'name' => 'Подготовка']);
    $this->client->willRespond('PUT', 'entity/processingstage/stage-1', ['id' => 'stage-1', 'name' => 'Сборка']);

    $found = $this->api->getProcessingStageById('stage-1');
    $created = $this->api->createProcessingStage(new ProcessingStageDto(name: 'Подготовка'));
    $updated = $this->api->updateProcessingStage('stage-1', new ProcessingStageDto(name: 'Сборка'));
    $this->api->deleteProcessingStage('stage-1');

    expect($found)->toBeInstanceOf(ProcessingStageDto::class);
    expect($created->name)->toBe('Подготовка');
    expect($updated->name)->toBe('Сборка');
    expect($this->client->calls)->toContain(
        ['method' => 'DELETE', 'uri' => 'entity/processingstage/stage-1', 'payload' => []],
    );
});

it('supports processing stage batch routes', function () {
    $this->client->willRespond('POST', 'entity/processingstage/batch', [
        ['id' => 'stage-1', 'name' => 'Подготовка'],
    ]);
    $this->client->willRespond('POST', 'entity/processingstage/delete', [
        ['meta' => ['href' => 'https://example.test/stage-1', 'type' => 'processingstage']],
    ]);

    $created = $this->api->createProcessingStagesBatch(new MoySkladDtoCollection([
        new ProcessingStageDto(name: 'Подготовка'),
    ]));
    $deleted = $this->api->deleteProcessingStagesBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/stage-1', type: 'processingstage')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(ProcessingStageDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('exposes processing stages api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->processingStagesApi())->toBeInstanceOf(ProcessingStagesApi::class);
    expect($sdk->processingStagesApi())->toBeInstanceOf(ProcessingStagesApiInterface::class);
});
