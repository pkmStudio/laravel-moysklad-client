<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO списка характеристик модификаций Remap 1.2.
 *
 * Хранит metadata списка и коллекцию характеристик модификаций в `rows`.
 *
 * @property-read MoySkladDtoCollection<VariantCharacteristicDto> $rows
 */
final readonly class VariantCharacteristicListDto implements MoySkladDtoInterface
{
    /**
     * @param MoySkladDtoCollection<VariantCharacteristicDto> $rows
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public MoySkladDtoCollection $rows = new MoySkladDtoCollection,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            rows: MoySkladDtoCollection::fromRows(
                VariantCharacteristicDto::class,
                isset($data['rows']) && is_array($data['rows']) ? $data['rows'] : [],
            ),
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
