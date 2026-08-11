<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `CommissionReportOutPositionList` Remap 1.2.
 *
 * Хранит постраничный список позиций выданного отчета комиссионера:
 * meta и коллекцию `CommissionReportOutPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<CommissionReportOutPositionDto> $rows
 */
final readonly class CommissionReportOutPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = CommissionReportOutPositionDto::class;
}
