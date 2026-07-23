<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * @property-read MoySkladDtoCollection<StoreSlotDto> $rows
 */
final readonly class StoreSlotListDto implements MoySkladDtoInterface
{
    /**
     * @param MoySkladDtoCollection<StoreSlotDto> $rows
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaListDto $meta = null,
        public MoySkladDtoCollection $rows = new MoySkladDtoCollection,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaListDto::fromArray($data['meta']) : null,
            rows: MoySkladDtoCollection::fromRows(StoreSlotDto::class, isset($data['rows']) && is_array($data['rows']) ? $data['rows'] : []),
            additionalProperties: array_diff_key($data, array_flip(['meta', 'rows'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'rows' => $this->rows->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
