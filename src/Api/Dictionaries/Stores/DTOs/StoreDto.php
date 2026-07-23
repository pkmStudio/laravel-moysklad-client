<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Stores\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

/**
 * DTO схемы `Store` Remap 1.2.
 *
 * Хранит склад: имя, коды, адрес, родительский склад, зоны, ячейки, доп. поля,
 * владельца, группу доступа и metadata.
 */
final readonly class StoreDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $group
     * @param array<string, mixed> $addressFull
     * @param array<string, mixed> $parent
     * @param array<int, array<string, mixed>> $attributes
     * @param array<string, mixed> $zones
     * @param array<string, mixed> $slots
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $owner = [],
        public ?bool $shared = null,
        public array $group = [],
        public ?string $updated = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?bool $archived = null,
        public ?string $address = null,
        public array $addressFull = [],
        public ?string $pathName = null,
        public array $parent = [],
        public array $attributes = [],
        public array $zones = [],
        public array $slots = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            owner: self::arrayValue($data, 'owner'),
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            group: self::arrayValue($data, 'group'),
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            address: isset($data['address']) ? (string) $data['address'] : null,
            addressFull: self::arrayValue($data, 'addressFull'),
            pathName: isset($data['pathName']) ? (string) $data['pathName'] : null,
            parent: self::arrayValue($data, 'parent'),
            attributes: self::arrayValue($data, 'attributes'),
            zones: self::arrayValue($data, 'zones'),
            slots: self::arrayValue($data, 'slots'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'owner',
                'shared',
                'group',
                'updated',
                'name',
                'description',
                'code',
                'externalCode',
                'archived',
                'address',
                'addressFull',
                'pathName',
                'parent',
                'attributes',
                'zones',
                'slots',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'owner' => $this->owner,
            'shared' => $this->shared,
            'group' => $this->group,
            'updated' => $this->updated,
            'name' => $this->name,
            'description' => $this->description,
            'code' => $this->code,
            'externalCode' => $this->externalCode,
            'archived' => $this->archived,
            'address' => $this->address,
            'addressFull' => $this->addressFull,
            'pathName' => $this->pathName,
            'parent' => $this->parent,
            'attributes' => $this->attributes,
            'zones' => $this->zones,
            'slots' => $this->slots,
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
