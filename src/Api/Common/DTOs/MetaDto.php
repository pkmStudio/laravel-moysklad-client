<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Meta` Remap 1.2.
 *
 * Хранит ссылку на ресурс, тип сущности, media type и ссылку на metadata.
 */
final readonly class MetaDto implements MoySkladDtoInterface
{
    /**
     * @param  array<string, mixed>  $additionalProperties
     */
    public function __construct(
        public ?string $href = null,
        public ?string $type = null,
        public ?string $mediaType = null,
        public ?string $metadataHref = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            href: isset($data['href']) ? (string) $data['href'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
            mediaType: isset($data['mediaType']) ? (string) $data['mediaType'] : null,
            metadataHref: isset($data['metadataHref']) ? (string) $data['metadataHref'] : null,
            additionalProperties: array_diff_key($data, array_flip(['href', 'type', 'mediaType', 'metadataHref'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'href' => $this->href,
            'type' => $this->type,
            'mediaType' => $this->mediaType,
            'metadataHref' => $this->metadataHref,
        ]), static fn (mixed $value): bool => $value !== null);
    }
}
