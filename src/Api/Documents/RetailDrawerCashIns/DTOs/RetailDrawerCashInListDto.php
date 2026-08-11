<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashIns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `RetailDrawerCashInList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `RetailDrawerCashInDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<RetailDrawerCashInDto> $rows
 */
final readonly class RetailDrawerCashInListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = RetailDrawerCashInDto::class;
}
