<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Losses\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `LossPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `LossPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<LossPositionDto> $rows
 */
final readonly class LossPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = LossPositionDto::class;
}
