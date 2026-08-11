<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `CommissionReportInPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `CommissionReportInPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<CommissionReportInPositionDto> $rows
 */
final readonly class CommissionReportInPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = CommissionReportInPositionDto::class;
}
