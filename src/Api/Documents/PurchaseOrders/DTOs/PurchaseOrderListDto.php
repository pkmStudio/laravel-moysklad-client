<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `PurchaseOrderList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `PurchaseOrderDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<PurchaseOrderDto> $rows
 */
final readonly class PurchaseOrderListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = PurchaseOrderDto::class;
}
