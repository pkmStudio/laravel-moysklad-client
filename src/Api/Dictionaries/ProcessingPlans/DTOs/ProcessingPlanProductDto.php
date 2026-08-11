<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `ProcessingPlanProduct` Remap 1.2.
 *
 * Хранит готовый продукт техкарты: assortment/product, количество и metadata.
 */
final readonly class ProcessingPlanProductDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $assortment
     * @param array<string, mixed> $product
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $assortment = [],
        public array $product = [],
        public ?float $quantity = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            assortment: self::arrayValue($data, 'assortment'),
            product: self::arrayValue($data, 'product'),
            quantity: isset($data['quantity']) ? (float) $data['quantity'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'assortment',
                'product',
                'quantity',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'assortment' => $this->assortment,
            'product' => $this->product,
            'quantity' => $this->quantity,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @return array<mixed>
     */
    private static function arrayValue(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];
    }
}
