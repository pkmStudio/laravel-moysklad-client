<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

/**
 * DTO metadata складов Remap 1.2.
 *
 * Хранит metadata справочника складов, дополнительные поля и флаг создания
 * общих складов.
 */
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
