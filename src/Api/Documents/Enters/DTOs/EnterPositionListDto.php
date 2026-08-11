<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Enters\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `EnterPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `EnterPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<EnterPositionDto> $rows
 */
final readonly class EnterPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = EnterPositionDto::class;
}
