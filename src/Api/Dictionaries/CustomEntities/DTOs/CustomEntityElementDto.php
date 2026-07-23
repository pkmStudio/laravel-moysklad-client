<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `CustomEntityElement` Remap 1.2.
 *
 * Хранит элемент пользовательского справочника: имя, коды, описание, доступ,
 * владельца, отдел и значения дополнительных полей.
 */
final readonly class CustomEntityElementDto implements MoySkladDtoInterface
{
    /**
     * @param array<int, array<string, mixed>> $attributes
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $group
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $updated = null,
        public ?string $name = null,
        public ?string $code = null,
        public ?string $description = null,
        public ?string $externalCode = null,
        public array $attributes = [],
        public array $owner = [],
        public ?bool $shared = null,
        public array $group = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: self::stringOrNull($data, 'id'),
            accountId: self::stringOrNull($data, 'accountId'),
            updated: self::stringOrNull($data, 'updated'),
            name: self::stringOrNull($data, 'name'),
            code: self::stringOrNull($data, 'code'),
            description: self::stringOrNull($data, 'description'),
            externalCode: self::stringOrNull($data, 'externalCode'),
            attributes: self::arrayList($data, 'attributes'),
            owner: self::arrayValue($data, 'owner'),
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            group: self::arrayValue($data, 'group'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'updated',
                'name',
                'code',
                'description',
                'externalCode',
                'attributes',
                'owner',
                'shared',
                'group',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'updated' => $this->updated,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'externalCode' => $this->externalCode,
            'attributes' => $this->attributes,
            'owner' => $this->owner,
            'shared' => $this->shared,
            'group' => $this->group,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function stringOrNull(array $data, string $key): ?string
    {
        return isset($data[$key]) ? (string) $data[$key] : null;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private static function arrayValue(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];
    }

    /**
     * @param array<string, mixed> $data
     * @return array<int, array<string, mixed>>
     */
    private static function arrayList(array $data, string $key): array
    {
        if (! isset($data[$key]) || ! is_array($data[$key])) {
            return [];
        }

        return array_values(array_filter($data[$key], 'is_array'));
    }
}
