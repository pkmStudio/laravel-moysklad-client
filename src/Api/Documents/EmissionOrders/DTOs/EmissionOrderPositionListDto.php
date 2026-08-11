<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `EmissionOrderPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `EmissionOrderPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<EmissionOrderPositionDto> $rows
 */
final readonly class EmissionOrderPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = EmissionOrderPositionDto::class;
}
