<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\ImageListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Consignment` Remap 1.2.
 *
 * Хранит партию: метку, срок годности, коды, архивность, товар ассортимента,
 * штрихкоды, изображения товара, доп. поля и metadata.
 */
final readonly class ConsignmentDto implements MoySkladDtoInterface
{
    /**
     * @param array<int, array<string, mixed>> $attributes
     * @param array<string, mixed> $assortment
     * @param array<int, array<string, mixed>> $barcodes
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?bool $archived = null,
        public array $attributes = [],
        public array $assortment = [],
        public array $barcodes = [],
        public ?string $code = null,
        public ?string $description = null,
        public ?string $expiryDate = null,
        public ?string $externalCode = null,
        public ?ImageListDto $images = null,
        public ?string $label = null,
        public ?string $name = null,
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
            assortment: self::arrayValue($data, 'assortment'),
            barcodes: self::arrayValue($data, 'barcodes'),
            code: isset($data['code']) ? (string) $data['code'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            expiryDate: isset($data['expiryDate']) ? (string) $data['expiryDate'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            images: isset($data['images']) && is_array($data['images']) ? ImageListDto::fromArray($data['images']) : null,
            label: isset($data['label']) ? (string) $data['label'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'archived',
                'attributes',
                'assortment',
                'barcodes',
                'code',
                'description',
                'expiryDate',
                'externalCode',
                'images',
                'label',
                'name',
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
            'assortment' => $this->assortment,
            'barcodes' => $this->barcodes,
            'code' => $this->code,
            'description' => $this->description,
            'expiryDate' => $this->expiryDate,
            'externalCode' => $this->externalCode,
            'images' => $this->images?->toArray(),
            'label' => $this->label,
            'name' => $this->name,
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
