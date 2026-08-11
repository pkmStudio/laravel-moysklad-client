<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Inventories\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `InventoryList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `InventoryDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<InventoryDto> $rows
 */
final readonly class InventoryListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = InventoryDto::class;
}
