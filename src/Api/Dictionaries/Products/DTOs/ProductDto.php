<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

/**
 * DTO схемы `Product` Remap 1.2.
 *
 * Хранит товар: номенклатурные поля, артикул, цены, НДС, штрихкоды, упаковки,
 * изображения, файлы, доп. поля, папку товара и metadata.
 */
final readonly class ProductDto implements MoySkladDtoInterface
{
    /**
     * @param  array<string, mixed>  $alcoholic
     * @param  array<string, mixed>  $group
     * @param  array<string, mixed>  $owner
     * @param  array<string, mixed>  $supplier
     * @param  array<string, mixed>  $country
     * @param  array<string, mixed>  $uom
     * @param  array<string, mixed>  $productFolder
     * @param  array<string, mixed>  $images
     * @param  array<string, mixed>  $files
     * @param  array<string, mixed>  $buyPrice
     * @param  array<string, mixed>  $minPrice
     * @param  array<int, array<string, mixed>>  $salePrices
     * @param  array<int, array<string, mixed>>  $barcodes
     * @param  array<int, array<string, mixed>>  $packs
     * @param  array<int, array<string, mixed>>  $attributes
     * @param  array<int, string>  $things
     * @param  array<string, mixed>  $minimumStock
     * @param  array<string, mixed>  $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $alcoholic = [],
        public ?string $name = null,
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?string $article = null,
        public ?bool $archived = null,
        public ?bool $tobacco = null,
        public ?string $pathName = null,
        public ?string $description = null,
        public ?int $vat = null,
        public ?bool $vatEnabled = null,
        public ?bool $useParentVat = null,
        public ?int $effectiveVat = null,
        public ?bool $effectiveVatEnabled = null,
        public ?bool $discountProhibited = null,
        public ?int $variantsCount = null,
        public ?bool $isSerialTrackable = null,
        public ?bool $shared = null,
        public array $group = [],
        public array $owner = [],
        public ?string $updated = null,
        public ?float $weight = null,
        public ?float $volume = null,
        public array $buyPrice = [],
        public array $salePrices = [],
        public array $supplier = [],
        public array $country = [],
        public array $uom = [],
        public array $productFolder = [],
        public array $images = [],
        public array $files = [],
        public array $barcodes = [],
        public array $packs = [],
        public ?string $trackingType = null,
        public ?string $tnved = null,
        public ?string $paymentItemType = null,
        public ?string $taxSystem = null,
        public array $attributes = [],
        public ?float $minimumBalance = null,
        public array $minimumStock = [],
        public array $things = [],
        public ?string $syncId = null,
        public ?bool $partialDisposal = null,
        public ?string $ppeType = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            alcoholic: self::arrayValue($data, 'alcoholic'),
            name: isset($data['name']) ? (string) $data['name'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            article: isset($data['article']) ? (string) $data['article'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            tobacco: isset($data['tobacco']) ? (bool) $data['tobacco'] : null,
            pathName: isset($data['pathName']) ? (string) $data['pathName'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            vat: isset($data['vat']) ? (int) $data['vat'] : null,
            vatEnabled: isset($data['vatEnabled']) ? (bool) $data['vatEnabled'] : null,
            useParentVat: isset($data['useParentVat']) ? (bool) $data['useParentVat'] : null,
            effectiveVat: isset($data['effectiveVat']) ? (int) $data['effectiveVat'] : null,
            effectiveVatEnabled: isset($data['effectiveVatEnabled']) ? (bool) $data['effectiveVatEnabled'] : null,
            discountProhibited: isset($data['discountProhibited']) ? (bool) $data['discountProhibited'] : null,
            variantsCount: isset($data['variantsCount']) ? (int) $data['variantsCount'] : null,
            isSerialTrackable: isset($data['isSerialTrackable']) ? (bool) $data['isSerialTrackable'] : null,
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            group: self::arrayValue($data, 'group'),
            owner: self::arrayValue($data, 'owner'),
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            weight: isset($data['weight']) ? (float) $data['weight'] : null,
            volume: isset($data['volume']) ? (float) $data['volume'] : null,
            buyPrice: self::arrayValue($data, 'buyPrice'),
            salePrices: self::arrayValue($data, 'salePrices'),
            supplier: self::arrayValue($data, 'supplier'),
            country: self::arrayValue($data, 'country'),
            uom: self::arrayValue($data, 'uom'),
            productFolder: self::arrayValue($data, 'productFolder'),
            images: self::arrayValue($data, 'images'),
            files: self::arrayValue($data, 'files'),
            barcodes: self::arrayValue($data, 'barcodes'),
            packs: self::arrayValue($data, 'packs'),
            trackingType: isset($data['trackingType']) ? (string) $data['trackingType'] : null,
            tnved: isset($data['tnved']) ? (string) $data['tnved'] : null,
            paymentItemType: isset($data['paymentItemType']) ? (string) $data['paymentItemType'] : null,
            taxSystem: isset($data['taxSystem']) ? (string) $data['taxSystem'] : null,
            attributes: self::arrayValue($data, 'attributes'),
            minimumBalance: isset($data['minimumBalance']) ? (float) $data['minimumBalance'] : null,
            minimumStock: self::arrayValue($data, 'minimumStock'),
            things: self::arrayValue($data, 'things'),
            syncId: isset($data['syncId']) ? (string) $data['syncId'] : null,
            partialDisposal: isset($data['partialDisposal']) ? (bool) $data['partialDisposal'] : null,
            ppeType: isset($data['ppeType']) ? (string) $data['ppeType'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'alcoholic',
                'name',
                'code',
                'externalCode',
                'article',
                'archived',
                'tobacco',
                'pathName',
                'description',
                'vat',
                'vatEnabled',
                'useParentVat',
                'effectiveVat',
                'effectiveVatEnabled',
                'discountProhibited',
                'variantsCount',
                'isSerialTrackable',
                'shared',
                'group',
                'owner',
                'updated',
                'weight',
                'volume',
                'buyPrice',
                'salePrices',
                'supplier',
                'country',
                'uom',
                'productFolder',
                'images',
                'files',
                'barcodes',
                'packs',
                'trackingType',
                'tnved',
                'paymentItemType',
                'taxSystem',
                'attributes',
                'minimumBalance',
                'minimumStock',
                'things',
                'syncId',
                'partialDisposal',
                'ppeType',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'alcoholic' => $this->alcoholic,
            'name' => $this->name,
            'code' => $this->code,
            'externalCode' => $this->externalCode,
            'article' => $this->article,
            'archived' => $this->archived,
            'tobacco' => $this->tobacco,
            'pathName' => $this->pathName,
            'description' => $this->description,
            'vat' => $this->vat,
            'vatEnabled' => $this->vatEnabled,
            'useParentVat' => $this->useParentVat,
            'effectiveVat' => $this->effectiveVat,
            'effectiveVatEnabled' => $this->effectiveVatEnabled,
            'discountProhibited' => $this->discountProhibited,
            'variantsCount' => $this->variantsCount,
            'isSerialTrackable' => $this->isSerialTrackable,
            'shared' => $this->shared,
            'group' => $this->group,
            'owner' => $this->owner,
            'updated' => $this->updated,
            'weight' => $this->weight,
            'volume' => $this->volume,
            'buyPrice' => $this->buyPrice,
            'salePrices' => $this->salePrices,
            'supplier' => $this->supplier,
            'country' => $this->country,
            'uom' => $this->uom,
            'productFolder' => $this->productFolder,
            'images' => $this->images,
            'files' => $this->files,
            'barcodes' => $this->barcodes,
            'packs' => $this->packs,
            'trackingType' => $this->trackingType,
            'tnved' => $this->tnved,
            'paymentItemType' => $this->paymentItemType,
            'taxSystem' => $this->taxSystem,
            'attributes' => $this->attributes,
            'minimumBalance' => $this->minimumBalance,
            'minimumStock' => $this->minimumStock,
            'things' => $this->things,
            'syncId' => $this->syncId,
            'partialDisposal' => $this->partialDisposal,
            'ppeType' => $this->ppeType,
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
