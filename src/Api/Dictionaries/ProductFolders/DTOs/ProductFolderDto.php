<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

/**
 * DTO схемы `ProductFolder` Remap 1.2.
 *
 * Хранит группу товаров: имя, коды, путь, родительскую группу, признаки доступа,
 * владельца, группу и metadata.
 */
final readonly class ProductFolderDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $group
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $productFolder
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $name = null,
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?bool $archived = null,
        public ?string $pathName = null,
        public ?string $description = null,
        public ?int $vat = null,
        public ?bool $vatEnabled = null,
        public ?int $effectiveVat = null,
        public ?bool $effectiveVatEnabled = null,
        public ?bool $useParentVat = null,
        public ?bool $shared = null,
        public array $group = [],
        public array $owner = [],
        public ?string $updated = null,
        public array $productFolder = [],
        public ?string $taxSystem = null,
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
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            pathName: isset($data['pathName']) ? (string) $data['pathName'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            vat: isset($data['vat']) ? (int) $data['vat'] : null,
            vatEnabled: isset($data['vatEnabled']) ? (bool) $data['vatEnabled'] : null,
            effectiveVat: isset($data['effectiveVat']) ? (int) $data['effectiveVat'] : null,
            effectiveVatEnabled: isset($data['effectiveVatEnabled']) ? (bool) $data['effectiveVatEnabled'] : null,
            useParentVat: isset($data['useParentVat']) ? (bool) $data['useParentVat'] : null,
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            group: self::arrayValue($data, 'group'),
            owner: self::arrayValue($data, 'owner'),
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            productFolder: self::arrayValue($data, 'productFolder'),
            taxSystem: isset($data['taxSystem']) ? (string) $data['taxSystem'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'name',
                'code',
                'externalCode',
                'archived',
                'pathName',
                'description',
                'vat',
                'vatEnabled',
                'effectiveVat',
                'effectiveVatEnabled',
                'useParentVat',
                'shared',
                'group',
                'owner',
                'updated',
                'productFolder',
                'taxSystem',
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
            'archived' => $this->archived,
            'pathName' => $this->pathName,
            'description' => $this->description,
            'vat' => $this->vat,
            'vatEnabled' => $this->vatEnabled,
            'effectiveVat' => $this->effectiveVat,
            'effectiveVatEnabled' => $this->effectiveVatEnabled,
            'useParentVat' => $this->useParentVat,
            'shared' => $this->shared,
            'group' => $this->group,
            'owner' => $this->owner,
            'updated' => $this->updated,
            'productFolder' => $this->productFolder,
            'taxSystem' => $this->taxSystem,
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
