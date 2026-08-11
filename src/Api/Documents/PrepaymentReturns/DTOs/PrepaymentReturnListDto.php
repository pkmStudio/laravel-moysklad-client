<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `PrepaymentReturnList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `PrepaymentReturnDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<PrepaymentReturnDto> $rows
 */
final readonly class PrepaymentReturnListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = PrepaymentReturnDto::class;
}
