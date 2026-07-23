<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `VariantCharacteristic` Remap 1.2.
 *
 * Хранит характеристику модификаций: имя, тип значения, обязательность и metadata.
 */
final readonly class VariantCharacteristicDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $name = null,
        public ?string $type = null,
        public ?bool $required = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
            required: isset($data['required']) ? (bool) $data['required'] : null,
            additionalProperties: array_diff_key($data, array_flip(['meta', 'id', 'name', 'type', 'required'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'required' => $this->required,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
