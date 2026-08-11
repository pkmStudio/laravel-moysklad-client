<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\FactureOuts\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `FactureOutList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `FactureOutDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<FactureOutDto> $rows
 */
final readonly class FactureOutListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = FactureOutDto::class;
}
