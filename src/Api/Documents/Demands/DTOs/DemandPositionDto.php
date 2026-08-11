<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Demands\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `DemandPosition` Remap 1.2.
 *
 * Хранит Позиция Отгрузки: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class DemandPositionDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'assortment' => 'array',
        'cost' => 'int',
        'declaration' => 'array',
        'discount' => 'float',
        'pack' => 'array',
        'price' => 'float',
        'quantity' => 'float',
        'slot' => 'array',
        'things' => 'array',
        'trackingCodes' => 'array',
        'trackingCodes_1162' => 'array',
        'overhead' => 'int',
        'vat' => 'int',
        'vatEnabled' => 'bool',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
    ];

    /**
     * @param array<string, mixed> $assortment
     * @param array<string, mixed> $declaration
     * @param array<string, mixed> $pack
     * @param array<string, mixed> $slot
     * @param array<string, mixed> $things
     * @param array<string, mixed> $trackingCodes
     * @param array<string, mixed> $trackingCodes_1162
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $assortment = [],
        public ?int $cost = null,
        public array $declaration = [],
        public ?float $discount = null,
        public array $pack = [],
        public ?float $price = null,
        public ?float $quantity = null,
        public array $slot = [],
        public array $things = [],
        public array $trackingCodes = [],
        public array $trackingCodes_1162 = [],
        public ?int $overhead = null,
        public ?int $vat = null,
        public ?bool $vatEnabled = null,
        private array $additionalProperties = [],
    ) {}
}
