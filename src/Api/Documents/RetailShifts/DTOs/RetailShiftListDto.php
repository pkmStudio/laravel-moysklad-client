<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailShifts\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `RetailShiftList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `RetailShiftDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<RetailShiftDto> $rows
 */
final readonly class RetailShiftListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = RetailShiftDto::class;
}
