<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\ImageListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Variant` Remap 1.2.
 *
 * Хранит модификацию товара: имя, коды, связанный товар, характеристики, цены,
 * штрихкоды, упаковки, изображения, серийные номера и metadata.
 */
final readonly class VariantDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $product
     * @param array<int, array<string, mixed>> $characteristics
     * @param array<int, array<string, mixed>> $salePrices
     * @param array<string, mixed> $buyPrice
     * @param array<string, mixed> $minPrice
     * @param array<int, array<string, mixed>> $barcodes
     * @param array<int, array<string, mixed>> $packs
     * @param array<string, mixed> $minimumStock
     * @param array<int, string> $things
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $updated = null,
        public ?string $name = null,
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?bool $archived = null,
        public ?string $description = null,
        public ?bool $discountProhibited = null,
        public array $product = [],
        public array $characteristics = [],
        public array $salePrices = [],
        public array $buyPrice = [],
        public array $minPrice = [],
        public array $barcodes = [],
        public array $packs = [],
        public ?ImageListDto $images = null,
        public array $minimumStock = [],
        public array $things = [],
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
            code: isset($data['code']) ? (string) $data['code'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            discountProhibited: isset($data['discountProhibited']) ? (bool) $data['discountProhibited'] : null,
            product: self::arrayValue($data, 'product'),
            characteristics: self::arrayValue($data, 'characteristics'),
            salePrices: self::arrayValue($data, 'salePrices'),
            buyPrice: self::arrayValue($data, 'buyPrice'),
            minPrice: self::arrayValue($data, 'minPrice'),
            barcodes: self::arrayValue($data, 'barcodes'),
            packs: self::arrayValue($data, 'packs'),
            images: isset($data['images']) && is_array($data['images']) ? ImageListDto::fromArray($data['images']) : null,
            minimumStock: self::arrayValue($data, 'minimumStock'),
            things: self::arrayValue($data, 'things'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'updated',
                'name',
                'code',
                'externalCode',
                'archived',
                'description',
                'discountProhibited',
                'product',
                'characteristics',
                'salePrices',
                'buyPrice',
                'minPrice',
                'barcodes',
                'packs',
                'images',
                'minimumStock',
                'things',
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
            'externalCode' => $this->externalCode,
            'archived' => $this->archived,
            'description' => $this->description,
            'discountProhibited' => $this->discountProhibited,
            'product' => $this->product,
            'characteristics' => $this->characteristics,
            'salePrices' => $this->salePrices,
            'buyPrice' => $this->buyPrice,
            'minPrice' => $this->minPrice,
            'barcodes' => $this->barcodes,
            'packs' => $this->packs,
            'images' => $this->images?->toArray(),
            'minimumStock' => $this->minimumStock,
            'things' => $this->things,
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
