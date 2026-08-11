<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `DemandList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `DemandDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<DemandDto> $rows
 */
final readonly class DemandListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = DemandDto::class;
}
