<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `ProcessingMaterialList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `ProcessingMaterialDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<ProcessingMaterialDto> $rows
 */
final readonly class ProcessingMaterialListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = ProcessingMaterialDto::class;
}
