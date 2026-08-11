<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `PurchaseReturnPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `PurchaseReturnPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<PurchaseReturnPositionDto> $rows
 */
final readonly class PurchaseReturnPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = PurchaseReturnPositionDto::class;
}
