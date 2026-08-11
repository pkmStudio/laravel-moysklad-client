<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Losses\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `LossPosition` Remap 1.2.
 *
 * Хранит Позиция Списания: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class LossPositionDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'assortment' => 'array',
        'declaration' => 'array',
        'pack' => 'array',
        'price' => 'float',
        'quantity' => 'float',
        'reason' => 'string',
        'slot' => 'array',
        'things' => 'array',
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
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $assortment = [],
        public array $declaration = [],
        public array $pack = [],
        public ?float $price = null,
        public ?float $quantity = null,
        public ?string $reason = null,
        public array $slot = [],
        public array $things = [],
        private array $additionalProperties = [],
    ) {}
}
