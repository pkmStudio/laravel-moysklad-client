<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Enters\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `EnterPosition` Remap 1.2.
 *
 * Хранит Позиция Оприходования: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class EnterPositionDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'assortment' => 'array',
        'country' => 'array',
        'gtd' => 'array',
        'overhead' => 'int',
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
     * @param array<string, mixed> $country
     * @param array<string, mixed> $gtd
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
        public array $country = [],
        public array $gtd = [],
        public ?int $overhead = null,
        public array $pack = [],
        public ?float $price = null,
        public ?float $quantity = null,
        public ?string $reason = null,
        public array $slot = [],
        public array $things = [],
        private array $additionalProperties = [],
    ) {}
}
