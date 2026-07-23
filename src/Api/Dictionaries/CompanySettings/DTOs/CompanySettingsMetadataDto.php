<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `CompanySettingsMetadata` Remap 1.2.
 *
 * Хранит metadata настроек компании и коллекцию пользовательских справочников в `customEntities`.
 *
 * @property-read MoySkladDtoCollection<CustomEntityMetadataDto> $customEntities
 */
final readonly class CompanySettingsMetadataDto implements MoySkladDtoInterface
{
    /**
     * @param MoySkladDtoCollection<CustomEntityMetadataDto> $customEntities
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public MoySkladDtoCollection $customEntities = new MoySkladDtoCollection,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            customEntities: MoySkladDtoCollection::fromRows(
                CustomEntityMetadataDto::class,
                isset($data['customEntities']) && is_array($data['customEntities']) ? $data['customEntities'] : [],
            ),
            additionalProperties: array_diff_key($data, array_flip(['meta', 'customEntities'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'customEntities' => $this->customEntities->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
