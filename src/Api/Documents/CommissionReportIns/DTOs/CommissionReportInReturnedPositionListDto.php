<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `CommissionReportInReturnedPositionList` Remap 1.2.
 *
 * Хранит постраничный список позиций возврата на склад комиссионера:
 * meta и коллекцию `CommissionReportInReturnedPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<CommissionReportInReturnedPositionDto> $rows
 */
final readonly class CommissionReportInReturnedPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = CommissionReportInReturnedPositionDto::class;
}
