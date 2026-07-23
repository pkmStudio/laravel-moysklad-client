<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders\Contracts\ProcessingPlanFoldersApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders\DTOs\ProcessingPlanFolderDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders\DTOs\ProcessingPlanFolderListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders\ProcessingPlanFoldersApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ProcessingPlanFoldersApi($this->client);
});

it('gets processing plan folders', function () {
    $this->client->willRespond('GET', 'entity/processingplanfolder', [
        'rows' => [['id' => 'folder-1', 'name' => 'Группа техкарт']],
    ]);

    $result = $this->api->getProcessingPlanFolders();

    expect($result)->toBeInstanceOf(ProcessingPlanFolderListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ProcessingPlanFolderDto::class);
    expect($result->rows->all()[0]->name)->toBe('Группа техкарт');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/processingplanfolder',
        'payload' => ['limit' => 1000, 'offset' => 0],
    ]);
});

it('hydrates the processing plan folder dto shape without losing unknown fields', function () {
    $folder = ProcessingPlanFolderDto::fromArray([
        'name' => 'Группа техкарт',
        'code' => 'code-1',
        'processingplanfolder' => ['meta' => ['href' => 'https://example.test/parent']],
        'unknownField' => 'kept',
    ]);

    expect($folder->code)->toBe('code-1');
    expect($folder->processingplanfolder['meta']['href'])->toBe('https://example.test/parent');
    expect($folder->toArray()['unknownField'])->toBe('kept');
});

it('supports processing plan folder crud routes', function () {
    $this->client->willRespond('GET', 'entity/processingplanfolder/folder-1', ['id' => 'folder-1', 'name' => 'Группа']);
    $this->client->willRespond('POST', 'entity/processingplanfolder', ['id' => 'folder-1', 'name' => 'Группа']);
    $this->client->willRespond('PUT', 'entity/processingplanfolder/folder-1', ['id' => 'folder-1', 'name' => 'Новая группа']);

    $found = $this->api->getProcessingPlanFolderById('folder-1');
    $created = $this->api->createProcessingPlanFolder(new ProcessingPlanFolderDto(name: 'Группа'));
    $updated = $this->api->updateProcessingPlanFolder('folder-1', new ProcessingPlanFolderDto(name: 'Новая группа'));
    $this->api->deleteProcessingPlanFolder('folder-1');

    expect($found)->toBeInstanceOf(ProcessingPlanFolderDto::class);
    expect($created->name)->toBe('Группа');
    expect($updated->name)->toBe('Новая группа');
});

it('supports processing plan folder batch and metadata routes', function () {
    $this->client->willRespond('POST', 'entity/processingplanfolder/batch', [
        ['id' => 'folder-1', 'name' => 'Группа'],
    ]);
    $this->client->willRespond('POST', 'entity/processingplanfolder/delete', [
        ['meta' => ['href' => 'https://example.test/folder-1', 'type' => 'processingplanfolder']],
    ]);
    $this->client->willRespond('GET', 'entity/processingplanfolder/metadata', [
        'meta' => ['href' => 'https://example.test/metadata', 'type' => 'processingplanfolder'],
    ]);

    $created = $this->api->createProcessingPlanFoldersBatch(new MoySkladDtoCollection([
        new ProcessingPlanFolderDto(name: 'Группа'),
    ]));
    $deleted = $this->api->deleteProcessingPlanFoldersBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/folder-1', type: 'processingplanfolder')),
    ]));
    $metadata = $this->api->getProcessingPlanFolderMetadata();

    expect($created->all()[0])->toBeInstanceOf(ProcessingPlanFolderDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
    expect($metadata)->toBeInstanceOf(MetadataDto::class);
});

it('exposes processing plan folders api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->processingPlanFoldersApi())->toBeInstanceOf(ProcessingPlanFoldersApi::class);
    expect($sdk->processingPlanFoldersApi())->toBeInstanceOf(ProcessingPlanFoldersApiInterface::class);
});
