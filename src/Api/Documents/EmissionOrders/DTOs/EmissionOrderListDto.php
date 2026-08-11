<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `EmissionOrderList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `EmissionOrderDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<EmissionOrderDto> $rows
 */
final readonly class EmissionOrderListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = EmissionOrderDto::class;
}
