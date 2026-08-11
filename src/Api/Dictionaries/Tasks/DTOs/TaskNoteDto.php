<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `TaskNote` Remap 1.2.
 *
 * Хранит комментарий к задаче: текст, автора, приложение-автора, момент
 * создания, файлы комментария и metadata.
 */
final readonly class TaskNoteDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $author
     * @param array<string, mixed> $authorApplication
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $author = [],
        public array $authorApplication = [],
        public ?string $moment = null,
        public ?string $text = null,
        public ?TaskNoteFileListDto $files = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            author: self::arrayValue($data, 'author'),
            authorApplication: self::arrayValue($data, 'authorApplication'),
            moment: isset($data['moment']) ? (string) $data['moment'] : null,
            text: isset($data['text']) ? (string) $data['text'] : null,
            files: isset($data['files']) && is_array($data['files']) ? TaskNoteFileListDto::fromArray($data['files']) : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'author',
                'authorApplication',
                'moment',
                'text',
                'files',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'author' => $this->author,
            'authorApplication' => $this->authorApplication,
            'moment' => $this->moment,
            'text' => $this->text,
            'files' => $this->files?->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @return array<mixed>
     */
    private static function arrayValue(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];
    }
}
