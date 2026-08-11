<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `InvoiceOutPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `InvoiceOutPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<InvoiceOutPositionDto> $rows
 */
final readonly class InvoiceOutPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = InvoiceOutPositionDto::class;
}
