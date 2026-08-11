<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `InvoiceOutList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `InvoiceOutDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<InvoiceOutDto> $rows
 */
final readonly class InvoiceOutListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = InvoiceOutDto::class;
}
