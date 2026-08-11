<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\DTOs\ProcessingStageDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\DTOs\ProcessingStageListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/processingstages`.
 */
interface ProcessingStagesApiInterface extends MoySkladApiInterface
{
    public function getProcessingStages(
        int $limit = 1000,
        int $offset = 0,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ProcessingStageListDto;

    public function createProcessingStage(ProcessingStageDto $stage, ?string $expand = null): ProcessingStageDto;

    /**
     * @param MoySkladDtoCollection<ProcessingStageDto> $stages
     * @return MoySkladDtoCollection<ProcessingStageDto>
     */
    public function createProcessingStagesBatch(MoySkladDtoCollection $stages, ?string $expand = null): MoySkladDtoCollection;

    public function getProcessingStageById(string $id, ?string $expand = null): ProcessingStageDto;

    public function updateProcessingStage(string $id, ProcessingStageDto $stage, ?string $expand = null): ProcessingStageDto;

    public function deleteProcessingStage(string $id): void;

    /**
     * @param MoySkladDtoCollection<ProcessingStageDto> $stages
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingStagesBatch(MoySkladDtoCollection $stages): MoySkladDtoCollection;
}
