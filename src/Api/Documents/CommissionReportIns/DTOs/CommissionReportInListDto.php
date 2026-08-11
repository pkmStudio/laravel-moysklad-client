<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `CommissionReportInList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `CommissionReportInDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<CommissionReportInDto> $rows
 */
final readonly class CommissionReportInListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = CommissionReportInDto::class;
}
