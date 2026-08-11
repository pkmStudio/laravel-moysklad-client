<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\SalesReturns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `SalesReturnPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `SalesReturnPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<SalesReturnPositionDto> $rows
 */
final readonly class SalesReturnPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = SalesReturnPositionDto::class;
}
