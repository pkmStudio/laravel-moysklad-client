<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `SalesChannel` Remap 1.2.
 *
 * Хранит канал продаж: имя, тип, коды, описание, признаки доступа и архива,
 * владельца, отдел и metadata.
 */
final readonly class SalesChannelDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $group
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?bool $archived = null,
        public ?string $code = null,
        public ?string $description = null,
        public ?string $externalCode = null,
        public array $group = [],
        public ?string $name = null,
        public array $owner = [],
        public ?bool $shared = null,
        public ?string $type = null,
        public ?string $updated = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: self::stringOrNull($data, 'id'),
            accountId: self::stringOrNull($data, 'accountId'),
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            code: self::stringOrNull($data, 'code'),
            description: self::stringOrNull($data, 'description'),
            externalCode: self::stringOrNull($data, 'externalCode'),
            group: isset($data['group']) && is_array($data['group']) ? $data['group'] : [],
            name: self::stringOrNull($data, 'name'),
            owner: isset($data['owner']) && is_array($data['owner']) ? $data['owner'] : [],
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            type: self::stringOrNull($data, 'type'),
            updated: self::stringOrNull($data, 'updated'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'archived',
                'code',
                'description',
                'externalCode',
                'group',
                'name',
                'owner',
                'shared',
                'type',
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
            'code' => $this->code,
            'description' => $this->description,
            'externalCode' => $this->externalCode,
            'group' => $this->group,
            'name' => $this->name,
            'owner' => $this->owner,
            'shared' => $this->shared,
            'type' => $this->type,
            'updated' => $this->updated,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function stringOrNull(array $data, string $key): ?string
    {
        return isset($data[$key]) ? (string) $data[$key] : null;
    }
}
