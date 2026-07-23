<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Services\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Service` Remap 1.2.
 *
 * Хранит услугу: наименование, коды, НДС, цены, единицу измерения, группу услуг,
 * файлы, штрихкоды, доп. поля, владельца, группу доступа и metadata.
 */
final readonly class ServiceDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $group
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $buyPrice
     * @param array<int, array<string, mixed>> $salePrices
     * @param array<string, mixed> $uom
     * @param array<string, mixed> $productFolder
     * @param array<int, array<string, mixed>> $barcodes
     * @param array<int, array<string, mixed>> $attributes
     * @param array<string, mixed> $minPrice
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?bool $archived = null,
        public ?string $name = null,
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?string $pathName = null,
        public ?string $description = null,
        public ?int $vat = null,
        public ?bool $vatEnabled = null,
        public ?bool $useParentVat = null,
        public ?int $effectiveVat = null,
        public ?bool $effectiveVatEnabled = null,
        public ?bool $discountProhibited = null,
        public ?bool $shared = null,
        public array $group = [],
        public array $owner = [],
        public ?string $updated = null,
        public array $buyPrice = [],
        public array $salePrices = [],
        public array $uom = [],
        public array $productFolder = [],
        public ?FileListDto $files = null,
        public array $barcodes = [],
        public ?string $paymentItemType = null,
        public ?string $taxSystem = null,
        public array $attributes = [],
        public array $minPrice = [],
        public ?string $syncId = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            pathName: isset($data['pathName']) ? (string) $data['pathName'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            vat: isset($data['vat']) ? (int) $data['vat'] : null,
            vatEnabled: isset($data['vatEnabled']) ? (bool) $data['vatEnabled'] : null,
            useParentVat: isset($data['useParentVat']) ? (bool) $data['useParentVat'] : null,
            effectiveVat: isset($data['effectiveVat']) ? (int) $data['effectiveVat'] : null,
            effectiveVatEnabled: isset($data['effectiveVatEnabled']) ? (bool) $data['effectiveVatEnabled'] : null,
            discountProhibited: isset($data['discountProhibited']) ? (bool) $data['discountProhibited'] : null,
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            group: self::arrayValue($data, 'group'),
            owner: self::arrayValue($data, 'owner'),
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            buyPrice: self::arrayValue($data, 'buyPrice'),
            salePrices: self::arrayValue($data, 'salePrices'),
            uom: self::arrayValue($data, 'uom'),
            productFolder: self::arrayValue($data, 'productFolder'),
            files: isset($data['files']) && is_array($data['files']) ? FileListDto::fromArray($data['files']) : null,
            barcodes: self::arrayValue($data, 'barcodes'),
            paymentItemType: isset($data['paymentItemType']) ? (string) $data['paymentItemType'] : null,
            taxSystem: isset($data['taxSystem']) ? (string) $data['taxSystem'] : null,
            attributes: self::arrayValue($data, 'attributes'),
            minPrice: self::arrayValue($data, 'minPrice'),
            syncId: isset($data['syncId']) ? (string) $data['syncId'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'archived',
                'name',
                'code',
                'externalCode',
                'pathName',
                'description',
                'vat',
                'vatEnabled',
                'useParentVat',
                'effectiveVat',
                'effectiveVatEnabled',
                'discountProhibited',
                'shared',
                'group',
                'owner',
                'updated',
                'buyPrice',
                'salePrices',
                'uom',
                'productFolder',
                'files',
                'barcodes',
                'paymentItemType',
                'taxSystem',
                'attributes',
                'minPrice',
                'syncId',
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
            'name' => $this->name,
            'code' => $this->code,
            'externalCode' => $this->externalCode,
            'pathName' => $this->pathName,
            'description' => $this->description,
            'vat' => $this->vat,
            'vatEnabled' => $this->vatEnabled,
            'useParentVat' => $this->useParentVat,
            'effectiveVat' => $this->effectiveVat,
            'effectiveVatEnabled' => $this->effectiveVatEnabled,
            'discountProhibited' => $this->discountProhibited,
            'shared' => $this->shared,
            'group' => $this->group,
            'owner' => $this->owner,
            'updated' => $this->updated,
            'buyPrice' => $this->buyPrice,
            'salePrices' => $this->salePrices,
            'uom' => $this->uom,
            'productFolder' => $this->productFolder,
            'files' => $this->files?->toArray(),
            'barcodes' => $this->barcodes,
            'paymentItemType' => $this->paymentItemType,
            'taxSystem' => $this->taxSystem,
            'attributes' => $this->attributes,
            'minPrice' => $this->minPrice,
            'syncId' => $this->syncId,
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
