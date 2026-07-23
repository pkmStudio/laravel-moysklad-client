<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы изображения Remap 1.2.
 *
 * Хранит название, имя файла, размер, дату обновления и ссылки на миниатюры.
 */
final readonly class ImageDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $title = null,
        public ?string $filename = null,
        public ?int $size = null,
        public ?string $updated = null,
        public ?MetaDto $tiny = null,
        public ?MetaDto $miniature = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            filename: isset($data['filename']) ? (string) $data['filename'] : null,
            size: isset($data['size']) ? (int) $data['size'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            tiny: isset($data['tiny']) && is_array($data['tiny']) ? MetaDto::fromArray($data['tiny']) : null,
            miniature: isset($data['miniature']) && is_array($data['miniature']) ? MetaDto::fromArray($data['miniature']) : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'title',
                'filename',
                'size',
                'updated',
                'tiny',
                'miniature',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'title' => $this->title,
            'filename' => $this->filename,
            'size' => $this->size,
            'updated' => $this->updated,
            'tiny' => $this->tiny?->toArray(),
            'miniature' => $this->miniature?->toArray(),
        ]), static fn (mixed $value): bool => $value !== null);
    }
}
