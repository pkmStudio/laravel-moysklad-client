<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `ProcessingPlanFolder` Remap 1.2.
 *
 * Хранит группу техкарт: имя, коды, описание, архивность, доступ, владельца,
 * отдел, родительскую группу и metadata.
 */
final readonly class ProcessingPlanFolderDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $group
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $processingplanfolder
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $name = null,
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?string $description = null,
        public ?bool $archived = null,
        public ?string $pathName = null,
        public ?bool $shared = null,
        public ?string $updated = null,
        public array $group = [],
        public array $owner = [],
        public array $processingplanfolder = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            pathName: isset($data['pathName']) ? (string) $data['pathName'] : null,
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            group: self::arrayValue($data, 'group'),
            owner: self::arrayValue($data, 'owner'),
            processingplanfolder: self::arrayValue($data, 'processingplanfolder'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'name',
                'code',
                'externalCode',
                'description',
                'archived',
                'pathName',
                'shared',
                'updated',
                'group',
                'owner',
                'processingplanfolder',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'name' => $this->name,
            'code' => $this->code,
            'externalCode' => $this->externalCode,
            'description' => $this->description,
            'archived' => $this->archived,
            'pathName' => $this->pathName,
            'shared' => $this->shared,
            'updated' => $this->updated,
            'group' => $this->group,
            'owner' => $this->owner,
            'processingplanfolder' => $this->processingplanfolder,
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
