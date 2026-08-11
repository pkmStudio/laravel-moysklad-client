<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `MovePositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `MovePositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<MovePositionDto> $rows
 */
final readonly class MovePositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = MovePositionDto::class;
}
