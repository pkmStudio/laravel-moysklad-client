<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `PurchaseOrderPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `PurchaseOrderPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<PurchaseOrderPositionDto> $rows
 */
final readonly class PurchaseOrderPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = PurchaseOrderPositionDto::class;
}
