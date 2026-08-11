<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Supplies\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `SupplyList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `SupplyDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<SupplyDto> $rows
 */
final readonly class SupplyListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = SupplyDto::class;
}
