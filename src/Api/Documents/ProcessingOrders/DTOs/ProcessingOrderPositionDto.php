<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `ProcessingOrderPosition` Remap 1.2.
 *
 * Хранит Позиция Заказа на производство: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class ProcessingOrderPositionDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'quantity' => 'float',
        'reserve' => 'float',
        'assortment' => 'array',
        'pack' => 'array',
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
        public ?float $quantity = null,
        public ?float $reserve = null,
        public array $assortment = [],
        public array $pack = [],
        private array $additionalProperties = [],
    ) {}
}
