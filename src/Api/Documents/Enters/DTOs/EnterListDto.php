<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Enters\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `EnterList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `EnterDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<EnterDto> $rows
 */
final readonly class EnterListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = EnterDto::class;
}
