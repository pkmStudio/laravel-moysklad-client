<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `DemandPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `DemandPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<DemandPositionDto> $rows
 */
final readonly class DemandPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = DemandPositionDto::class;
}
