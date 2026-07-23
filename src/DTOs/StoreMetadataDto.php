<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

final readonly class StoreMetadataDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?AttributeMetaInfoListDto $attributes = null,
        public ?bool $createShared = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            attributes: isset($data['attributes']) && is_array($data['attributes'])
                ? AttributeMetaInfoListDto::fromArray($data['attributes'])
                : null,
            createShared: isset($data['createShared']) ? (bool) $data['createShared'] : null,
            additionalProperties: array_diff_key($data, array_flip(['meta', 'attributes', 'createShared'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'attributes' => $this->attributes?->toArray(),
            'createShared' => $this->createShared,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
