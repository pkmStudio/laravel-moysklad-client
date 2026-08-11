<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PaymentIns\DTOs;

use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentListDto;

/**
 * DTO списка `PaymentInList` Remap 1.2.
 *
 * Хранит постраничный список: meta и коллекцию `PaymentInDto` в `rows`.
 *
 * @property-read \PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection<PaymentInDto> $rows
 */
final readonly class PaymentInListDto extends AbstractDocumentListDto
{
    protected const string ROW_CLASS = PaymentInDto::class;
}
