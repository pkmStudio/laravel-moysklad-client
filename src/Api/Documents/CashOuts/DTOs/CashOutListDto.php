<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CashOuts\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `CashOutList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `CashOutDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<CashOutDto> $rows
 */
final readonly class CashOutListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = CashOutDto::class;
}
