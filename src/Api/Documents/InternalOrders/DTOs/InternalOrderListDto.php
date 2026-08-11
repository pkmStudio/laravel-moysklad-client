<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `InternalOrderList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `InternalOrderDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<InternalOrderDto> $rows
 */
final readonly class InternalOrderListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = InternalOrderDto::class;
}
