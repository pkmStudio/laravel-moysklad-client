<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `InternalOrderPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `InternalOrderPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<InternalOrderPositionDto> $rows
 */
final readonly class InternalOrderPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = InternalOrderPositionDto::class;
}
