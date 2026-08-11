<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Projects\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Project` Remap 1.2.
 *
 * Хранит проект: название, описание, код, внешний код, архивность, общий доступ,
 * владельца, отдел, дополнительные поля и metadata.
 */
final readonly class ProjectDto implements MoySkladDtoInterface
{
    /**
     * @param array<int, array<string, mixed>> $attributes
     * @param array<string, mixed> $group
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?bool $archived = null,
        public array $attributes = [],
        public ?string $code = null,
        public ?string $description = null,
        public ?string $externalCode = null,
        public array $group = [],
        public ?string $name = null,
        public array $owner = [],
        public ?bool $shared = null,
        public ?string $updated = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            attributes: self::arrayValue($data, 'attributes'),
            code: isset($data['code']) ? (string) $data['code'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            group: self::arrayValue($data, 'group'),
            name: isset($data['name']) ? (string) $data['name'] : null,
            owner: self::arrayValue($data, 'owner'),
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'archived',
                'attributes',
                'code',
                'description',
                'externalCode',
                'group',
                'name',
                'owner',
                'shared',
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
            'archived' => $this->archived,
            'attributes' => $this->attributes,
            'code' => $this->code,
            'description' => $this->description,
            'externalCode' => $this->externalCode,
            'group' => $this->group,
            'name' => $this->name,
            'owner' => $this->owner,
            'shared' => $this->shared,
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
