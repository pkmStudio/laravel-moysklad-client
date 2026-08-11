<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `CustomerOrderPosition` Remap 1.2.
 *
 * Хранит Позиция Заказа покупателя: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class CustomerOrderPositionDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'quantity' => 'float',
        'price' => 'float',
        'discount' => 'float',
        'reserve' => 'float',
        'shipped' => 'float',
        'vat' => 'int',
        'vatEnabled' => 'bool',
        'taxSystem' => 'string',
        'assortment' => 'array',
        'pack' => 'array',
        'stock' => 'array',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
    ];

    /**
     * @param array<string, mixed> $assortment
     * @param array<string, mixed> $pack
     * @param array<string, mixed> $stock
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?float $quantity = null,
        public ?float $price = null,
        public ?float $discount = null,
        public ?float $reserve = null,
        public ?float $shipped = null,
        public ?int $vat = null,
        public ?bool $vatEnabled = null,
        public ?string $taxSystem = null,
        public array $assortment = [],
        public array $pack = [],
        public array $stock = [],
        private array $additionalProperties = [],
    ) {}
}
