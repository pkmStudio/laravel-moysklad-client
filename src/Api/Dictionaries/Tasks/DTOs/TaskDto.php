<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Task` Remap 1.2.
 *
 * Хранит задачу: описание, сроки, отметку выполнения, ответственного,
 * автора, контрагента/юрлицо, связанный документ, тип задачи, заметки,
 * файлы и metadata.
 */
final readonly class TaskDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $agent
     * @param array<string, mixed> $assignee
     * @param array<string, mixed> $author
     * @param array<string, mixed> $authorApplication
     * @param array<string, mixed> $implementer
     * @param array<string, mixed> $operation
     * @param array<string, mixed> $state
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $agent = [],
        public array $assignee = [],
        public array $author = [],
        public array $authorApplication = [],
        public ?string $completed = null,
        public ?string $created = null,
        public ?string $description = null,
        public ?bool $done = null,
        public ?string $dueToDate = null,
        public ?FileListDto $files = null,
        public array $implementer = [],
        public ?TaskNoteListDto $notes = null,
        public array $operation = [],
        public array $state = [],
        public ?string $updated = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            agent: self::arrayValue($data, 'agent'),
            assignee: self::arrayValue($data, 'assignee'),
            author: self::arrayValue($data, 'author'),
            authorApplication: self::arrayValue($data, 'authorApplication'),
            completed: isset($data['completed']) ? (string) $data['completed'] : null,
            created: isset($data['created']) ? (string) $data['created'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            done: isset($data['done']) ? (bool) $data['done'] : null,
            dueToDate: isset($data['dueToDate']) ? (string) $data['dueToDate'] : null,
            files: isset($data['files']) && is_array($data['files']) ? FileListDto::fromArray($data['files']) : null,
            implementer: self::arrayValue($data, 'implementer'),
            notes: isset($data['notes']) && is_array($data['notes']) ? TaskNoteListDto::fromArray($data['notes']) : null,
            operation: self::arrayValue($data, 'operation'),
            state: self::arrayValue($data, 'state'),
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'agent',
                'assignee',
                'author',
                'authorApplication',
                'completed',
                'created',
                'description',
                'done',
                'dueToDate',
                'files',
                'implementer',
                'notes',
                'operation',
                'state',
                'updated',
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
            'assignee' => $this->assignee,
            'author' => $this->author,
            'authorApplication' => $this->authorApplication,
            'completed' => $this->completed,
            'created' => $this->created,
            'description' => $this->description,
            'done' => $this->done,
            'dueToDate' => $this->dueToDate,
            'files' => $this->files?->toArray(),
            'implementer' => $this->implementer,
            'notes' => $this->notes?->toArray(),
            'operation' => $this->operation,
            'state' => $this->state,
            'updated' => $this->updated,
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
