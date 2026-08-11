<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `CustomerOrderPositionList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `CustomerOrderPositionDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<CustomerOrderPositionDto> $rows
 */
final readonly class CustomerOrderPositionListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = CustomerOrderPositionDto::class;
}
