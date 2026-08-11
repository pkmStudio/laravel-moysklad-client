<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Supplies\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `SupplyPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `SupplyPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<SupplyPositionDto> $rows
 */
final readonly class SupplyPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = SupplyPositionDto::class;
}
