<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `MoveList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `MoveDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<MoveDto> $rows
 */
final readonly class MoveListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = MoveDto::class;
}
