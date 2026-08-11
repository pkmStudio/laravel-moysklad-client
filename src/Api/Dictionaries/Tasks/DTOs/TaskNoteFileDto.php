<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `TaskNoteFile` Remap 1.2.
 *
 * Хранит файл комментария к задаче: имя, название, размер, автора загрузки,
 * миниатюры изображений и metadata.
 */
final readonly class TaskNoteFileDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $createdBy
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $title = null,
        public ?string $filename = null,
        public ?int $size = null,
        public ?string $created = null,
        public array $createdBy = [],
        public ?MetaDto $tiny = null,
        public ?MetaDto $miniature = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            filename: isset($data['filename']) ? (string) $data['filename'] : null,
            size: isset($data['size']) ? (int) $data['size'] : null,
            created: isset($data['created']) ? (string) $data['created'] : null,
            createdBy: isset($data['createdBy']) && is_array($data['createdBy']) ? $data['createdBy'] : [],
            tiny: isset($data['tiny']) && is_array($data['tiny']) ? MetaDto::fromArray($data['tiny']) : null,
            miniature: isset($data['miniature']) && is_array($data['miniature']) ? MetaDto::fromArray($data['miniature']) : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'title',
                'filename',
                'size',
                'created',
                'createdBy',
                'tiny',
                'miniature',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'title' => $this->title,
            'filename' => $this->filename,
            'size' => $this->size,
            'created' => $this->created,
            'createdBy' => $this->createdBy,
            'tiny' => $this->tiny?->toArray(),
            'miniature' => $this->miniature?->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
