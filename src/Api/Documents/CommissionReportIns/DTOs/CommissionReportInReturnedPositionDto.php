<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `CommissionReportInReturnedPosition` Remap 1.2.
 *
 * Хранит Позиция возврата на склад комиссионера Полученного отчета комиссионера: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class CommissionReportInReturnedPositionDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'quantity' => 'float',
        'price' => 'float',
        'reward' => 'float',
        'vat' => 'int',
        'vatEnabled' => 'bool',
        'assortment' => 'array',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
    ];

    /**
     * @param array<string, mixed> $assortment
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?float $quantity = null,
        public ?float $price = null,
        public ?float $reward = null,
        public ?int $vat = null,
        public ?bool $vatEnabled = null,
        public array $assortment = [],
        private array $additionalProperties = [],
    ) {}
}
