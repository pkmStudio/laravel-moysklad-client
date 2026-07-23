<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\PriceTypes\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `PriceType` Remap 1.2.
 *
 * Хранит тип цены: metadata, ID, название и внешний код.
 */
final readonly class PriceTypeDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $name = null,
        public ?string $externalCode = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            additionalProperties: array_diff_key($data, array_flip(['meta', 'id', 'name', 'externalCode'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'name' => $this->name,
            'externalCode' => $this->externalCode,
        ]), static fn (mixed $value): bool => $value !== null);
    }
}
