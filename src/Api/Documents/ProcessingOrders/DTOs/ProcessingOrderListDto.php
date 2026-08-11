<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `ProcessingOrderList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `ProcessingOrderDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<ProcessingOrderDto> $rows
 */
final readonly class ProcessingOrderListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = ProcessingOrderDto::class;
}
