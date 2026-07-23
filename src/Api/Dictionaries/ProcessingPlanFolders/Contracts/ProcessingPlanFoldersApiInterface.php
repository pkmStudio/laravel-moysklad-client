<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders\DTOs\ProcessingPlanFolderDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders\DTOs\ProcessingPlanFolderListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/processingPlanFolders`.
 */
interface ProcessingPlanFoldersApiInterface extends MoySkladApiInterface
{
    public function getProcessingPlanFolders(int $limit = 1000, int $offset = 0): ProcessingPlanFolderListDto;

    public function createProcessingPlanFolder(ProcessingPlanFolderDto $folder): ProcessingPlanFolderDto;

    /**
     * @param MoySkladDtoCollection<ProcessingPlanFolderDto> $folders
     * @return MoySkladDtoCollection<ProcessingPlanFolderDto>
     */
    public function createProcessingPlanFoldersBatch(MoySkladDtoCollection $folders): MoySkladDtoCollection;

    public function getProcessingPlanFolderById(string $id): ProcessingPlanFolderDto;

    public function updateProcessingPlanFolder(string $id, ProcessingPlanFolderDto $folder): ProcessingPlanFolderDto;

    public function deleteProcessingPlanFolder(string $id): void;

    /**
     * @param MoySkladDtoCollection<ProcessingPlanFolderDto> $folders
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingPlanFoldersBatch(MoySkladDtoCollection $folders): MoySkladDtoCollection;

    public function getProcessingPlanFolderMetadata(): MetadataDto;
}
