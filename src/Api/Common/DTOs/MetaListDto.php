<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы постраничной `Meta` Remap 1.2.
 *
 * Хранит ссылки и параметры пагинации списка: размер, limit, offset, next/previous.
 */
final readonly class MetaListDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?string $href = null,
        public ?string $type = null,
        public ?string $mediaType = null,
        public ?int $size = null,
        public ?int $limit = null,
        public ?int $offset = null,
        public ?string $nextHref = null,
        public ?string $previousHref = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            href: isset($data['href']) ? (string) $data['href'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
            mediaType: isset($data['mediaType']) ? (string) $data['mediaType'] : null,
            size: isset($data['size']) ? (int) $data['size'] : null,
            limit: isset($data['limit']) ? (int) $data['limit'] : null,
            offset: isset($data['offset']) ? (int) $data['offset'] : null,
            nextHref: isset($data['nextHref']) ? (string) $data['nextHref'] : null,
            previousHref: isset($data['previousHref']) ? (string) $data['previousHref'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'href',
                'type',
                'mediaType',
                'size',
                'limit',
                'offset',
                'nextHref',
                'previousHref',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'href' => $this->href,
            'type' => $this->type,
            'mediaType' => $this->mediaType,
            'size' => $this->size,
            'limit' => $this->limit,
            'offset' => $this->offset,
            'nextHref' => $this->nextHref,
            'previousHref' => $this->previousHref,
        ]), static fn (mixed $value): bool => $value !== null);
    }
}
