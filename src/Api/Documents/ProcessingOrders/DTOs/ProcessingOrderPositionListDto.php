<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `ProcessingOrderPositionList` Remap 1.2.
 *
 * Хранит постраничный список позиций заказа на производство:
 * meta и коллекцию `ProcessingOrderPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<ProcessingOrderPositionDto> $rows
 */
final readonly class ProcessingOrderPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = ProcessingOrderPositionDto::class;
}
