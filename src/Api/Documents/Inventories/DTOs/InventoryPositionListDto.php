<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Inventories\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `InventoryPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `InventoryPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<InventoryPositionDto> $rows
 */
final readonly class InventoryPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = InventoryPositionDto::class;
}
