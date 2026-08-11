<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Common\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;

/**
 * DTO схемы `EventNote` Remap 1.2.
 *
 * Хранит комментарий документа: текст, автора, момент создания, files и metadata.
 */
final readonly class EventNoteDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'author' => 'array',
        'authorApplication' => 'array',
        'created' => 'string',
        'description' => 'string',
        'files' => 'object',
        'moment' => 'string',
        'updated' => 'string',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'files' => FileListDto::class,
    ];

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
        public ?string $created = null,
        public ?string $description = null,
        public ?FileListDto $files = null,
        public ?string $moment = null,
        public ?string $updated = null,
        private array $additionalProperties = [],
    ) {}
}
