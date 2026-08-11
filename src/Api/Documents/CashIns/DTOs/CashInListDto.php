<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CashIns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `CashInList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `CashInDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<CashInDto> $rows
 */
final readonly class CashInListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = CashInDto::class;
}
