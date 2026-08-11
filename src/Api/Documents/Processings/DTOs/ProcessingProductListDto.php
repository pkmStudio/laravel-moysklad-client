<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `ProcessingProductList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `ProcessingProductDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<ProcessingProductDto> $rows
 */
final readonly class ProcessingProductListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = ProcessingProductDto::class;
}
