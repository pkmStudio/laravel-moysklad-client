<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `CustomEntityMetadata` Remap 1.2.
 *
 * Хранит metadata пользовательского справочника: ссылки, список доп. полей,
 * идентификатор, имя и настройку общего доступа для новых элементов.
 */
final readonly class CustomEntityMetadataDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?MetaDto $entityMeta = null,
        public ?AttributeMetaInfoListDto $attributes = null,
        public ?string $id = null,
        public ?string $name = null,
        public ?bool $createShared = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            entityMeta: isset($data['entityMeta']) && is_array($data['entityMeta'])
                ? MetaDto::fromArray($data['entityMeta'])
                : null,
            attributes: isset($data['attributes']) && is_array($data['attributes'])
                ? AttributeMetaInfoListDto::fromArray($data['attributes'])
                : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            createShared: isset($data['createShared']) ? (bool) $data['createShared'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'entityMeta',
                'attributes',
                'id',
                'name',
                'createShared',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'entityMeta' => $this->entityMeta?->toArray(),
            'attributes' => $this->attributes?->toArray(),
            'id' => $this->id,
            'name' => $this->name,
            'createShared' => $this->createShared,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
