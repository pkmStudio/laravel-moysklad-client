<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `PurchaseReturnList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `PurchaseReturnDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<PurchaseReturnDto> $rows
 */
final readonly class PurchaseReturnListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = PurchaseReturnDto::class;
}
