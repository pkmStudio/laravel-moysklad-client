<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Assortment` Remap 1.2.
 *
 * Хранит строку ассортимента: общие поля товара/услуги/комплекта/модификации/партии,
 * остаточные показатели и дополнительные поля конкретного типа номенклатуры.
 */
final readonly class AssortmentDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $group
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $productFolder
     * @param array<int, array<string, mixed>> $barcodes
     * @param array<int, array<string, mixed>> $salePrices
     * @param array<string, mixed> $buyPrice
     * @param array<string, mixed> $minPrice
     * @param array<int, array<string, mixed>> $attributes
     * @param array<string, mixed> $images
     * @param array<string, mixed> $files
     * @param array<string, mixed> $product
     * @param array<int, array<string, mixed>> $characteristics
     * @param array<string, mixed> $components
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
        public ?string $syncId = null,
        public ?string $description = null,
        public ?string $article = null,
        public ?string $pathName = null,
        public ?bool $archived = null,
        public ?bool $shared = null,
        public ?bool $discountProhibited = null,
        public ?int $vat = null,
        public ?bool $vatEnabled = null,
        public ?string $paymentItemType = null,
        public ?float $stock = null,
        public ?float $reserve = null,
        public ?float $inTransit = null,
        public ?float $quantity = null,
        public array $group = [],
        public array $owner = [],
        public array $productFolder = [],
        public array $barcodes = [],
        public array $salePrices = [],
        public array $buyPrice = [],
        public array $minPrice = [],
        public array $attributes = [],
        public array $images = [],
        public array $files = [],
        public array $product = [],
        public array $characteristics = [],
        public array $components = [],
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
            syncId: isset($data['syncId']) ? (string) $data['syncId'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            article: isset($data['article']) ? (string) $data['article'] : null,
            pathName: isset($data['pathName']) ? (string) $data['pathName'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            discountProhibited: isset($data['discountProhibited']) ? (bool) $data['discountProhibited'] : null,
            vat: isset($data['vat']) ? (int) $data['vat'] : null,
            vatEnabled: isset($data['vatEnabled']) ? (bool) $data['vatEnabled'] : null,
            paymentItemType: isset($data['paymentItemType']) ? (string) $data['paymentItemType'] : null,
            stock: isset($data['stock']) ? (float) $data['stock'] : null,
            reserve: isset($data['reserve']) ? (float) $data['reserve'] : null,
            inTransit: isset($data['inTransit']) ? (float) $data['inTransit'] : null,
            quantity: isset($data['quantity']) ? (float) $data['quantity'] : null,
            group: self::arrayValue($data, 'group'),
            owner: self::arrayValue($data, 'owner'),
            productFolder: self::arrayValue($data, 'productFolder'),
            barcodes: self::arrayValue($data, 'barcodes'),
            salePrices: self::arrayValue($data, 'salePrices'),
            buyPrice: self::arrayValue($data, 'buyPrice'),
            minPrice: self::arrayValue($data, 'minPrice'),
            attributes: self::arrayValue($data, 'attributes'),
            images: self::arrayValue($data, 'images'),
            files: self::arrayValue($data, 'files'),
            product: self::arrayValue($data, 'product'),
            characteristics: self::arrayValue($data, 'characteristics'),
            components: self::arrayValue($data, 'components'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'updated',
                'name',
                'code',
                'externalCode',
                'syncId',
                'description',
                'article',
                'pathName',
                'archived',
                'shared',
                'discountProhibited',
                'vat',
                'vatEnabled',
                'paymentItemType',
                'stock',
                'reserve',
                'inTransit',
                'quantity',
                'group',
                'owner',
                'productFolder',
                'barcodes',
                'salePrices',
                'buyPrice',
                'minPrice',
                'attributes',
                'images',
                'files',
                'product',
                'characteristics',
                'components',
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
            'syncId' => $this->syncId,
            'description' => $this->description,
            'article' => $this->article,
            'pathName' => $this->pathName,
            'archived' => $this->archived,
            'shared' => $this->shared,
            'discountProhibited' => $this->discountProhibited,
            'vat' => $this->vat,
            'vatEnabled' => $this->vatEnabled,
            'paymentItemType' => $this->paymentItemType,
            'stock' => $this->stock,
            'reserve' => $this->reserve,
            'inTransit' => $this->inTransit,
            'quantity' => $this->quantity,
            'group' => $this->group,
            'owner' => $this->owner,
            'productFolder' => $this->productFolder,
            'barcodes' => $this->barcodes,
            'salePrices' => $this->salePrices,
            'buyPrice' => $this->buyPrice,
            'minPrice' => $this->minPrice,
            'attributes' => $this->attributes,
            'images' => $this->images,
            'files' => $this->files,
            'product' => $this->product,
            'characteristics' => $this->characteristics,
            'components' => $this->components,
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
