<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `InvoiceInPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `InvoiceInPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<InvoiceInPositionDto> $rows
 */
final readonly class InvoiceInPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = InvoiceInPositionDto::class;
}
