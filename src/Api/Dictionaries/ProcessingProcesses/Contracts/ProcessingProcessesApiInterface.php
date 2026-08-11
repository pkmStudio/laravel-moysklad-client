<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\DTOs\ProcessingProcessDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\DTOs\ProcessingProcessListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\DTOs\ProcessingProcessPositionDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\DTOs\ProcessingProcessPositionListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/processingprocesses`.
 */
interface ProcessingProcessesApiInterface extends MoySkladApiInterface
{
    public function getProcessingProcesses(
        int $limit = 1000,
        int $offset = 0,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ProcessingProcessListDto;

    public function createProcessingProcess(ProcessingProcessDto $process, ?string $expand = null): ProcessingProcessDto;

    /**
     * @param MoySkladDtoCollection<ProcessingProcessDto> $processes
     * @return MoySkladDtoCollection<ProcessingProcessDto>
     */
    public function createProcessingProcessesBatch(MoySkladDtoCollection $processes, ?string $expand = null): MoySkladDtoCollection;

    public function getProcessingProcessById(string $id, ?string $expand = null): ProcessingProcessDto;

    public function updateProcessingProcess(string $id, ProcessingProcessDto $process, ?string $expand = null): ProcessingProcessDto;

    public function deleteProcessingProcess(string $id): void;

    /**
     * @param MoySkladDtoCollection<ProcessingProcessDto> $processes
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingProcessesBatch(MoySkladDtoCollection $processes): MoySkladDtoCollection;

    public function getProcessingProcessPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
    ): ProcessingProcessPositionListDto;

    public function createProcessingProcessPosition(
        string $id,
        ProcessingProcessPositionDto $position,
        ?string $expand = null,
    ): ProcessingProcessPositionDto;

    /**
     * @param MoySkladDtoCollection<ProcessingProcessPositionDto> $positions
     * @return MoySkladDtoCollection<ProcessingProcessPositionDto>
     */
    public function createProcessingProcessPositions(
        string $id,
        MoySkladDtoCollection $positions,
        ?string $expand = null,
    ): MoySkladDtoCollection;

    public function getProcessingProcessPositionById(string $id, string $positionId, ?string $expand = null): ProcessingProcessPositionDto;

    public function updateProcessingProcessPosition(
        string $id,
        string $positionId,
        ProcessingProcessPositionDto $position,
        ?string $expand = null,
    ): ProcessingProcessPositionDto;

    public function deleteProcessingProcessPosition(string $id, string $positionId): void;

    /**
     * @param MoySkladDtoCollection<ProcessingProcessPositionDto> $positions
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingProcessPositionsBatch(string $id, MoySkladDtoCollection $positions): MoySkladDtoCollection;
}
