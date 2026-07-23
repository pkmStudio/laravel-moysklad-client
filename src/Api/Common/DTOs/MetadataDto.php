<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO общей metadata Remap 1.2.
 *
 * Хранит metadata сущности, список дополнительных полей и статусы, если они есть
 * у конкретного раздела API.
 */
final readonly class MetadataDto implements MoySkladDtoInterface
{
    /**
     * @param  array<int, array<string, mixed>>  $attributes
     * @param  array<int, array<string, mixed>>  $states
     * @param  array<string, mixed>  $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public array $attributes = [],
        public array $states = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            attributes: isset($data['attributes']) && is_array($data['attributes']) ? $data['attributes'] : [],
            states: isset($data['states']) && is_array($data['states']) ? $data['states'] : [],
            additionalProperties: array_diff_key($data, array_flip(['meta', 'attributes', 'states'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'attributes' => $this->attributes,
            'states' => $this->states,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
