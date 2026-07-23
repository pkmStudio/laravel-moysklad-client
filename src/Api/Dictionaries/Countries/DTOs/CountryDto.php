<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Countries\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

/**
 * DTO схемы `Country` Remap 1.2.
 *
 * Хранит страну справочника: имя, код, внешний код, описание, владельца,
 * группу доступа и metadata.
 */
final readonly class CountryDto implements MoySkladDtoInterface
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
        public ?string $externalCode = null,
        public ?string $updated = null,
        public array $group = [],
        public array $owner = [],
        public ?bool $shared = null,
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
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            group: isset($data['group']) && is_array($data['group']) ? $data['group'] : [],
            owner: isset($data['owner']) && is_array($data['owner']) ? $data['owner'] : [],
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'name',
                'description',
                'code',
                'externalCode',
                'updated',
                'group',
                'owner',
                'shared',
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
            'externalCode' => $this->externalCode,
            'updated' => $this->updated,
            'group' => $this->group,
            'owner' => $this->owner,
            'shared' => $this->shared,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
