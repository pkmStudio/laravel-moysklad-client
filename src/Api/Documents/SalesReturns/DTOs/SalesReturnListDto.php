<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\SalesReturns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `SalesReturnList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `SalesReturnDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<SalesReturnDto> $rows
 */
final readonly class SalesReturnListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = SalesReturnDto::class;
}
