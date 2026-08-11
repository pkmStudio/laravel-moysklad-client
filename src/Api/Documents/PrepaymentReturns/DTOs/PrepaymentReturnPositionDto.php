<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `PrepaymentReturnPosition` Remap 1.2.
 *
 * Хранит Позиция Возврата предоплаты: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class PrepaymentReturnPositionDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'assortment' => 'array',
        'discount' => 'float',
        'pack' => 'array',
        'price' => 'float',
        'quantity' => 'float',
        'vat' => 'int',
        'vatEnabled' => 'bool',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
    ];

    /**
     * @param array<string, mixed> $assortment
     * @param array<string, mixed> $pack
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $assortment = [],
        public ?float $discount = null,
        public array $pack = [],
        public ?float $price = null,
        public ?float $quantity = null,
        public ?int $vat = null,
        public ?bool $vatEnabled = null,
        private array $additionalProperties = [],
    ) {}
}
