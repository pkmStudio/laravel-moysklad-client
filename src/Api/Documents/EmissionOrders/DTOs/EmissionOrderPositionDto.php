<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `EmissionOrderPosition` Remap 1.2.
 *
 * Хранит Позиция Заказа кодов маркировки: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class EmissionOrderPositionDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'assortment' => 'array',
        'quantity' => 'float',
        'status' => 'string',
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
        public array $assortment = [],
        public ?float $quantity = null,
        public ?string $status = null,
        private array $additionalProperties = [],
    ) {}
}
