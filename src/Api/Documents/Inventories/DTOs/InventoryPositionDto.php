<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Inventories\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `InventoryPosition` Remap 1.2.
 *
 * Хранит Позиция Инвентаризации: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class InventoryPositionDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'assortment' => 'array',
        'calculatedQuantity' => 'float',
        'correctionAmount' => 'float',
        'correctionSum' => 'float',
        'pack' => 'array',
        'price' => 'float',
        'things' => 'array',
        'quantity' => 'float',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
    ];

    /**
     * @param array<string, mixed> $assortment
     * @param array<string, mixed> $pack
     * @param array<string, mixed> $things
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $assortment = [],
        public ?float $calculatedQuantity = null,
        public ?float $correctionAmount = null,
        public ?float $correctionSum = null,
        public array $pack = [],
        public ?float $price = null,
        public array $things = [],
        public ?float $quantity = null,
        private array $additionalProperties = [],
    ) {}
}
