<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Projects\Contracts\ProjectsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Projects\DTOs\ProjectDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Projects\DTOs\ProjectListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Projects\Filters\ProjectFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\Projects\ProjectsApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ProjectsApi($this->client);
});

it('gets projects using a typed filter and search', function () {
    $this->client->willRespond('GET', 'entity/project', [
        'rows' => [['id' => 'project-1', 'name' => 'Новая система']],
    ]);

    $result = $this->api->getProjects(
        limit: 100,
        search: 'система',
        filter: ProjectFilter::make()->name('Новая система')->archived(false),
        expand: 'owner',
    );

    expect($result)->toBeInstanceOf(ProjectListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ProjectDto::class);
    expect($result->rows->all()[0]->name)->toBe('Новая система');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/project',
        'payload' => [
            'limit' => 100,
            'offset' => 0,
            'search' => 'система',
            'filter' => 'name=Новая система;archived=false',
            'expand' => 'owner',
        ],
    ]);
});

it('hydrates the project dto shape without losing unknown fields', function () {
    $project = ProjectDto::fromArray([
        'name' => 'Новая система',
        'code' => 'P-1',
        'attributes' => [['name' => 'Приоритет', 'value' => 'Высокий']],
        'owner' => ['meta' => ['href' => 'https://example.test/employee']],
        'unknownField' => 'kept',
    ]);

    expect($project->code)->toBe('P-1');
    expect($project->attributes[0]['value'])->toBe('Высокий');
    expect($project->owner['meta']['href'])->toBe('https://example.test/employee');
    expect($project->toArray()['unknownField'])->toBe('kept');
});

it('supports project crud routes', function () {
    $this->client->willRespond('GET', 'entity/project/project-1', ['id' => 'project-1', 'name' => 'Проект']);
    $this->client->willRespond('POST', 'entity/project', ['id' => 'project-1', 'name' => 'Проект']);
    $this->client->willRespond('PUT', 'entity/project/project-1', ['id' => 'project-1', 'name' => 'Новый проект']);

    $found = $this->api->getProjectById('project-1');
    $created = $this->api->createProject(new ProjectDto(name: 'Проект'));
    $updated = $this->api->updateProject('project-1', new ProjectDto(name: 'Новый проект'));
    $this->api->deleteProject('project-1');

    expect($found)->toBeInstanceOf(ProjectDto::class);
    expect($created->name)->toBe('Проект');
    expect($updated->name)->toBe('Новый проект');
    expect($this->client->calls)->toContain(
        ['method' => 'DELETE', 'uri' => 'entity/project/project-1', 'payload' => []],
    );
});

it('supports project batch routes', function () {
    $this->client->willRespond('POST', 'entity/project/batch', [
        ['id' => 'project-1', 'name' => 'Проект'],
    ]);
    $this->client->willRespond('POST', 'entity/project/delete', [
        ['meta' => ['href' => 'https://example.test/project-1', 'type' => 'project']],
    ]);

    $created = $this->api->createProjectsBatch(new MoySkladDtoCollection([
        new ProjectDto(name: 'Проект'),
    ]));
    $deleted = $this->api->deleteProjectsBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/project-1', type: 'project')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(ProjectDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('supports project metadata attribute routes', function () {
    $this->client->willRespond('GET', 'entity/project/metadata', [
        'attributes' => [['id' => 'attr-1', 'name' => 'Приоритет']],
    ]);
    $this->client->willRespond('GET', 'entity/project/metadata/attributes', [
        'rows' => [['id' => 'attr-1', 'name' => 'Приоритет']],
    ]);
    $this->client->willRespond('POST', 'entity/project/metadata/attributes', [
        'id' => 'attr-1',
        'name' => 'Приоритет',
    ]);
    $this->client->willRespond('GET', 'entity/project/metadata/attributes/attr-1', [
        'id' => 'attr-1',
        'name' => 'Приоритет',
    ]);
    $this->client->willRespond('PUT', 'entity/project/metadata/attributes/attr-1', [
        'id' => 'attr-1',
        'name' => 'Приоритет 2',
    ]);

    $metadata = $this->api->getProjectMetadata();
    $attributes = $this->api->getProjectMetadataAttributes();
    $created = $this->api->createProjectMetadataAttribute(new AttributeMetaInfoDto(name: 'Приоритет', type: 'string'));
    $found = $this->api->getProjectMetadataAttributeById('attr-1');
    $updated = $this->api->updateProjectMetadataAttribute('attr-1', new AttributeMetaInfoDto(name: 'Приоритет 2'));
    $this->api->deleteProjectMetadataAttribute('attr-1');

    expect($metadata)->toBeInstanceOf(MetadataDto::class);
    expect($attributes)->toBeInstanceOf(AttributeMetaInfoListDto::class);
    expect($created->name)->toBe('Приоритет');
    expect($found)->toBeInstanceOf(AttributeMetaInfoDto::class);
    expect($updated->name)->toBe('Приоритет 2');
    expect($this->client->calls)->toContain(
        ['method' => 'DELETE', 'uri' => 'entity/project/metadata/attributes/attr-1', 'payload' => []],
    );
});

it('exposes projects api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->projectsApi())->toBeInstanceOf(ProjectsApi::class);
    expect($sdk->projectsApi())->toBeInstanceOf(ProjectsApiInterface::class);
});
