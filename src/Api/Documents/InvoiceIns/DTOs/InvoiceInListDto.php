<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `InvoiceInList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `InvoiceInDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<InvoiceInDto> $rows
 */
final readonly class InvoiceInListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = InvoiceInDto::class;
}
