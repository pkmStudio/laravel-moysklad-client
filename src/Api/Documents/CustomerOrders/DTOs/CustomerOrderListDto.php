<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `CustomerOrderList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `CustomerOrderDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<CustomerOrderDto> $rows
 */
final readonly class CustomerOrderListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = CustomerOrderDto::class;
}
