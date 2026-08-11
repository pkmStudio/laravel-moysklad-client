<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `RetailDrawerCashOutList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `RetailDrawerCashOutDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<RetailDrawerCashOutDto> $rows
 */
final readonly class RetailDrawerCashOutListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = RetailDrawerCashOutDto::class;
}
