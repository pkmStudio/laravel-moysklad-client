<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

/**
 * DTO события контрагента Remap 1.2.
 *
 * Хранит описание события, автора, приложение автора, связанного контрагента и
 * metadata.
 */
final readonly class NoteDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $agent
     * @param array<string, mixed> $author
     * @param array<string, mixed> $authorApplication
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $agent = [],
        public array $author = [],
        public array $authorApplication = [],
        public ?string $created = null,
        public ?string $description = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            agent: self::arrayValue($data, 'agent'),
            author: self::arrayValue($data, 'author'),
            authorApplication: self::arrayValue($data, 'authorApplication'),
            created: isset($data['created']) ? (string) $data['created'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'agent',
                'author',
                'authorApplication',
                'created',
                'description',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'agent' => $this->agent,
            'author' => $this->author,
            'authorApplication' => $this->authorApplication,
            'created' => $this->created,
            'description' => $this->description,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<mixed>
     */
    private static function arrayValue(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];
    }
}
