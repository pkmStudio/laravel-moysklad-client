<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `PaymentOutList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `PaymentOutDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<PaymentOutDto> $rows
 */
final readonly class PaymentOutListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = PaymentOutDto::class;
}
