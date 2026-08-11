<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Projects\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Projects\DTOs\ProjectDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Projects\DTOs\ProjectListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/projects`.
 */
interface ProjectsApiInterface extends MoySkladApiInterface
{
    public function getProjects(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ProjectListDto;

    public function createProject(ProjectDto $project, ?string $expand = null): ProjectDto;

    /**
     * @param MoySkladDtoCollection<ProjectDto> $projects
     * @return MoySkladDtoCollection<ProjectDto>
     */
    public function createProjectsBatch(MoySkladDtoCollection $projects, ?string $expand = null): MoySkladDtoCollection;

    public function getProjectById(string $id, ?string $expand = null): ProjectDto;

    public function updateProject(string $id, ProjectDto $project, ?string $expand = null): ProjectDto;

    public function deleteProject(string $id): void;

    /**
     * @param MoySkladDtoCollection<ProjectDto> $projects
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProjectsBatch(MoySkladDtoCollection $projects): MoySkladDtoCollection;

    public function getProjectMetadata(): MetadataDto;

    public function getProjectMetadataAttributes(): AttributeMetaInfoListDto;

    public function createProjectMetadataAttribute(AttributeMetaInfoDto $attribute): AttributeMetaInfoDto;

    public function getProjectMetadataAttributeById(string $id): AttributeMetaInfoDto;

    public function updateProjectMetadataAttribute(string $id, AttributeMetaInfoDto $attribute): AttributeMetaInfoDto;

    public function deleteProjectMetadataAttribute(string $id): void;
}
