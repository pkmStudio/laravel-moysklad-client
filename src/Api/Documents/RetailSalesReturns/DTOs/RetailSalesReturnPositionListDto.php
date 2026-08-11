<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `RetailSalesReturnPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `RetailSalesReturnPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<RetailSalesReturnPositionDto> $rows
 */
final readonly class RetailSalesReturnPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = RetailSalesReturnPositionDto::class;
}
