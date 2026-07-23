<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

/**
 * DTO схемы `Bundle` Remap 1.2.
 *
 * Хранит данные комплекта: номенклатурные поля, цены, штрихкоды, папку,
 * изображения, файлы, компоненты и metadata.
 */
final readonly class BundleDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $group
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $country
     * @param array<string, mixed> $uom
     * @param array<string, mixed> $productFolder
     * @param array<string, mixed> $images
     * @param array<string, mixed> $files
     * @param array<int, array<string, mixed>> $barcodes
     * @param array<int, array<string, mixed>> $packs
     * @param array<int, array<string, mixed>> $salePrices
     * @param array<string, mixed> $buyPrice
     * @param array<string, mixed> $minPrice
     * @param array<string, mixed> $overhead
     * @param array<int, array<string, mixed>> $attributes
     * @param array<string, mixed> $components
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $name = null,
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?string $syncId = null,
        public ?string $updated = null,
        public ?bool $archived = null,
        public ?bool $shared = null,
        public ?string $description = null,
        public ?string $article = null,
        public ?string $pathName = null,
        public ?bool $discountProhibited = null,
        public ?bool $partialDisposal = null,
        public ?int $vat = null,
        public ?bool $vatEnabled = null,
        public ?bool $useParentVat = null,
        public ?int $effectiveVat = null,
        public ?bool $effectiveVatEnabled = null,
        public ?string $paymentItemType = null,
        public ?string $taxSystem = null,
        public ?string $trackingType = null,
        public ?string $tnved = null,
        public ?float $weight = null,
        public ?float $volume = null,
        public array $group = [],
        public array $owner = [],
        public array $country = [],
        public array $uom = [],
        public array $productFolder = [],
        public array $images = [],
        public array $files = [],
        public array $barcodes = [],
        public array $packs = [],
        public array $salePrices = [],
        public array $buyPrice = [],
        public array $minPrice = [],
        public array $overhead = [],
        public array $attributes = [],
        public array $components = [],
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
            syncId: isset($data['syncId']) ? (string) $data['syncId'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            article: isset($data['article']) ? (string) $data['article'] : null,
            pathName: isset($data['pathName']) ? (string) $data['pathName'] : null,
            discountProhibited: isset($data['discountProhibited']) ? (bool) $data['discountProhibited'] : null,
            partialDisposal: isset($data['partialDisposal']) ? (bool) $data['partialDisposal'] : null,
            vat: isset($data['vat']) ? (int) $data['vat'] : null,
            vatEnabled: isset($data['vatEnabled']) ? (bool) $data['vatEnabled'] : null,
            useParentVat: isset($data['useParentVat']) ? (bool) $data['useParentVat'] : null,
            effectiveVat: isset($data['effectiveVat']) ? (int) $data['effectiveVat'] : null,
            effectiveVatEnabled: isset($data['effectiveVatEnabled']) ? (bool) $data['effectiveVatEnabled'] : null,
            paymentItemType: isset($data['paymentItemType']) ? (string) $data['paymentItemType'] : null,
            taxSystem: isset($data['taxSystem']) ? (string) $data['taxSystem'] : null,
            trackingType: isset($data['trackingType']) ? (string) $data['trackingType'] : null,
            tnved: isset($data['tnved']) ? (string) $data['tnved'] : null,
            weight: isset($data['weight']) ? (float) $data['weight'] : null,
            volume: isset($data['volume']) ? (float) $data['volume'] : null,
            group: self::arrayValue($data, 'group'),
            owner: self::arrayValue($data, 'owner'),
            country: self::arrayValue($data, 'country'),
            uom: self::arrayValue($data, 'uom'),
            productFolder: self::arrayValue($data, 'productFolder'),
            images: self::arrayValue($data, 'images'),
            files: self::arrayValue($data, 'files'),
            barcodes: self::arrayValue($data, 'barcodes'),
            packs: self::arrayValue($data, 'packs'),
            salePrices: self::arrayValue($data, 'salePrices'),
            buyPrice: self::arrayValue($data, 'buyPrice'),
            minPrice: self::arrayValue($data, 'minPrice'),
            overhead: self::arrayValue($data, 'overhead'),
            attributes: self::arrayValue($data, 'attributes'),
            components: self::arrayValue($data, 'components'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'name',
                'code',
                'externalCode',
                'syncId',
                'updated',
                'archived',
                'shared',
                'description',
                'article',
                'pathName',
                'discountProhibited',
                'partialDisposal',
                'vat',
                'vatEnabled',
                'useParentVat',
                'effectiveVat',
                'effectiveVatEnabled',
                'paymentItemType',
                'taxSystem',
                'trackingType',
                'tnved',
                'weight',
                'volume',
                'group',
                'owner',
                'country',
                'uom',
                'productFolder',
                'images',
                'files',
                'barcodes',
                'packs',
                'salePrices',
                'buyPrice',
                'minPrice',
                'overhead',
                'attributes',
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
            'name' => $this->name,
            'code' => $this->code,
            'externalCode' => $this->externalCode,
            'syncId' => $this->syncId,
            'updated' => $this->updated,
            'archived' => $this->archived,
            'shared' => $this->shared,
            'description' => $this->description,
            'article' => $this->article,
            'pathName' => $this->pathName,
            'discountProhibited' => $this->discountProhibited,
            'partialDisposal' => $this->partialDisposal,
            'vat' => $this->vat,
            'vatEnabled' => $this->vatEnabled,
            'useParentVat' => $this->useParentVat,
            'effectiveVat' => $this->effectiveVat,
            'effectiveVatEnabled' => $this->effectiveVatEnabled,
            'paymentItemType' => $this->paymentItemType,
            'taxSystem' => $this->taxSystem,
            'trackingType' => $this->trackingType,
            'tnved' => $this->tnved,
            'weight' => $this->weight,
            'volume' => $this->volume,
            'group' => $this->group,
            'owner' => $this->owner,
            'country' => $this->country,
            'uom' => $this->uom,
            'productFolder' => $this->productFolder,
            'images' => $this->images,
            'files' => $this->files,
            'barcodes' => $this->barcodes,
            'packs' => $this->packs,
            'salePrices' => $this->salePrices,
            'buyPrice' => $this->buyPrice,
            'minPrice' => $this->minPrice,
            'overhead' => $this->overhead,
            'attributes' => $this->attributes,
            'components' => $this->components,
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
