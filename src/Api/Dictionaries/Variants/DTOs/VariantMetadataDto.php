<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO metadata модификаций Remap 1.2.
 *
 * Хранит metadata справочника модификаций и коллекцию доступных характеристик.
 *
 * @property-read MoySkladDtoCollection<VariantCharacteristicDto> $characteristics
 */
final readonly class VariantMetadataDto implements MoySkladDtoInterface
{
    /**
     * @param MoySkladDtoCollection<VariantCharacteristicDto> $characteristics
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public MoySkladDtoCollection $characteristics = new MoySkladDtoCollection,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            characteristics: MoySkladDtoCollection::fromRows(
                VariantCharacteristicDto::class,
                isset($data['characteristics']) && is_array($data['characteristics']) ? $data['characteristics'] : [],
            ),
            additionalProperties: array_diff_key($data, array_flip(['meta', 'characteristics'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'characteristics' => $this->characteristics->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
