<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Uoms\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

/**
 * DTO схемы `Uom` Remap 1.2.
 *
 * Хранит единицу измерения: имя, описание, код, внешний код, владельца, группу
 * доступа и metadata.
 */
final readonly class UomDto implements MoySkladDtoInterface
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
        public ?string $name = null,
        public ?string $description = null,
        public ?string $code = null,
        public array $group = [],
        public array $owner = [],
        public ?string $updated = null,
        public ?bool $shared = null,
        public ?string $externalCode = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            group: isset($data['group']) && is_array($data['group']) ? $data['group'] : [],
            owner: isset($data['owner']) && is_array($data['owner']) ? $data['owner'] : [],
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'name',
                'description',
                'code',
                'group',
                'owner',
                'updated',
                'shared',
                'externalCode',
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
            'description' => $this->description,
            'code' => $this->code,
            'group' => $this->group,
            'owner' => $this->owner,
            'updated' => $this->updated,
            'shared' => $this->shared,
            'externalCode' => $this->externalCode,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
