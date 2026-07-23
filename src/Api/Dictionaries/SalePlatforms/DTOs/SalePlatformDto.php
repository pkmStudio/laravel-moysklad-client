<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `SalePlatform` Remap 1.2.
 *
 * Хранит площадку для продаж: ID, название, группу площадок и metadata.
 */
final readonly class SalePlatformDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $name = null,
        public ?string $salePlatformGroup = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            salePlatformGroup: isset($data['salePlatformGroup']) ? (string) $data['salePlatformGroup'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'name',
                'salePlatformGroup',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'name' => $this->name,
            'salePlatformGroup' => $this->salePlatformGroup,
        ]), static fn (mixed $value): bool => $value !== null);
    }
}
