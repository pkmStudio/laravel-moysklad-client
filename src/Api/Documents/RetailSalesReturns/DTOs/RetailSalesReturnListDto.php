<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `RetailSalesReturnList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `RetailSalesReturnDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<RetailSalesReturnDto> $rows
 */
final readonly class RetailSalesReturnListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = RetailSalesReturnDto::class;
}
