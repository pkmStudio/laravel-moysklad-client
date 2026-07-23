<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\DTOs\CurrencyDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\PriceTypes\DTOs\PriceTypeDto;

/**
 * DTO схемы `CompanySettings` Remap 1.2.
 *
 * Хранит настройки компании: стандартную валюту, типы цен, стратегию скидок,
 * нумерацию документов, ограничения отгрузки, минимальные цены, корзину и адрес.
 *
 * @property-read MoySkladDtoCollection<PriceTypeDto> $priceTypes
 */
final readonly class CompanySettingsDto implements MoySkladDtoInterface
{
    /**
     * @param MoySkladDtoCollection<PriceTypeDto> $priceTypes
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?CurrencyDto $currency = null,
        public MoySkladDtoCollection $priceTypes = new MoySkladDtoCollection,
        public ?string $discountStrategy = null,
        public ?bool $globalOperationNumbering = null,
        public ?bool $checkShippingStock = null,
        public ?bool $checkMinPrice = null,
        public ?bool $useRecycleBin = null,
        public ?bool $useCompanyAddress = null,
        public ?string $companyAddress = null,
        public ?string $accountCountry = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            currency: isset($data['currency']) && is_array($data['currency']) ? CurrencyDto::fromArray($data['currency']) : null,
            priceTypes: MoySkladDtoCollection::fromRows(
                PriceTypeDto::class,
                isset($data['priceTypes']) && is_array($data['priceTypes']) ? $data['priceTypes'] : [],
            ),
            discountStrategy: isset($data['discountStrategy']) ? (string) $data['discountStrategy'] : null,
            globalOperationNumbering: isset($data['globalOperationNumbering']) ? (bool) $data['globalOperationNumbering'] : null,
            checkShippingStock: isset($data['checkShippingStock']) ? (bool) $data['checkShippingStock'] : null,
            checkMinPrice: isset($data['checkMinPrice']) ? (bool) $data['checkMinPrice'] : null,
            useRecycleBin: isset($data['useRecycleBin']) ? (bool) $data['useRecycleBin'] : null,
            useCompanyAddress: isset($data['useCompanyAddress']) ? (bool) $data['useCompanyAddress'] : null,
            companyAddress: isset($data['companyAddress']) ? (string) $data['companyAddress'] : null,
            accountCountry: isset($data['accountCountry']) ? (string) $data['accountCountry'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'currency',
                'priceTypes',
                'discountStrategy',
                'globalOperationNumbering',
                'checkShippingStock',
                'checkMinPrice',
                'useRecycleBin',
                'useCompanyAddress',
                'companyAddress',
                'accountCountry',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'currency' => $this->currency?->toArray(),
            'priceTypes' => $this->priceTypes->toArray(),
            'discountStrategy' => $this->discountStrategy,
            'globalOperationNumbering' => $this->globalOperationNumbering,
            'checkShippingStock' => $this->checkShippingStock,
            'checkMinPrice' => $this->checkMinPrice,
            'useRecycleBin' => $this->useRecycleBin,
            'useCompanyAddress' => $this->useCompanyAddress,
            'companyAddress' => $this->companyAddress,
            'accountCountry' => $this->accountCountry,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
