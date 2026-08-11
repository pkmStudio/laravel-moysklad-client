<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `PrepaymentReturnPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `PrepaymentReturnPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<PrepaymentReturnPositionDto> $rows
 */
final readonly class PrepaymentReturnPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = PrepaymentReturnPositionDto::class;
}
