<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Losses\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `LossList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `LossDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<LossDto> $rows
 */
final readonly class LossListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = LossDto::class;
}
