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
 * DTO ячейки склада Remap 1.2.
 *
 * Хранит имя, внешний код, штрихкод, связанную зону, дату обновления и metadata.
 */
final readonly class StoreSlotDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $zone
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $updated = null,
        public ?string $name = null,
        public ?string $externalCode = null,
        public ?string $barcode = null,
        public array $zone = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            barcode: isset($data['barcode']) ? (string) $data['barcode'] : null,
            zone: isset($data['zone']) && is_array($data['zone']) ? $data['zone'] : [],
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'updated',
                'name',
                'externalCode',
                'barcode',
                'zone',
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
            'externalCode' => $this->externalCode,
            'barcode' => $this->barcode,
            'zone' => $this->zone,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
