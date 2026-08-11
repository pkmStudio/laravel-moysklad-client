<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Moves\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `MovePosition` Remap 1.2.
 *
 * Хранит Позиция Перемещения: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class MovePositionDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'assortment' => 'array',
        'overhead' => 'int',
        'pack' => 'array',
        'price' => 'float',
        'quantity' => 'float',
        'sourceSlot' => 'array',
        'targetSlot' => 'array',
        'things' => 'array',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
    ];

    /**
     * @param array<string, mixed> $assortment
     * @param array<string, mixed> $pack
     * @param array<string, mixed> $sourceSlot
     * @param array<string, mixed> $targetSlot
     * @param array<string, mixed> $things
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $assortment = [],
        public ?int $overhead = null,
        public array $pack = [],
        public ?float $price = null,
        public ?float $quantity = null,
        public array $sourceSlot = [],
        public array $targetSlot = [],
        public array $things = [],
        private array $additionalProperties = [],
    ) {}
}
