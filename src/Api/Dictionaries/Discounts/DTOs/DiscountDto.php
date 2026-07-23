<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Discount` Remap 1.2.
 *
 * Хранит общую скидку из списка `entity/discount` и payload округления копеек:
 * базовые поля скидки, область применения по товарам/группам и subtype-поля,
 * если строка списка пришла как спеццена или накопительная скидка.
 */
final readonly class DiscountDto implements MoySkladDtoInterface
{
    /**
     * @param array<int, string> $agentTags
     * @param array<int, array<string, mixed>> $assortment
     * @param array<int, array<string, mixed>> $productFolders
     * @param array<int, array<string, mixed>> $levels
     * @param array<string, mixed> $specialPrice
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $name = null,
        public ?bool $active = null,
        public ?bool $allAgents = null,
        public array $agentTags = [],
        public ?bool $allProducts = null,
        public array $assortment = [],
        public array $productFolders = [],
        public array $levels = [],
        public ?bool $usePriceType = null,
        public ?float $discount = null,
        public array $specialPrice = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            active: isset($data['active']) ? (bool) $data['active'] : null,
            allAgents: isset($data['allAgents']) ? (bool) $data['allAgents'] : null,
            agentTags: self::stringList($data, 'agentTags'),
            allProducts: isset($data['allProducts']) ? (bool) $data['allProducts'] : null,
            assortment: self::arrayList($data, 'assortment'),
            productFolders: self::arrayList($data, 'productFolders'),
            levels: self::arrayList($data, 'levels'),
            usePriceType: isset($data['usePriceType']) ? (bool) $data['usePriceType'] : null,
            discount: isset($data['discount']) ? (float) $data['discount'] : null,
            specialPrice: self::arrayValue($data, 'specialPrice'),
            additionalProperties: array_diff_key($data, array_flip(self::keys())),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'name' => $this->name,
            'active' => $this->active,
            'allAgents' => $this->allAgents,
            'agentTags' => $this->agentTags,
            'allProducts' => $this->allProducts,
            'assortment' => $this->assortment,
            'productFolders' => $this->productFolders,
            'levels' => $this->levels,
            'usePriceType' => $this->usePriceType,
            'discount' => $this->discount,
            'specialPrice' => $this->specialPrice,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @return array<int, string>
     */
    private static function keys(): array
    {
        return [
            'meta',
            'id',
            'accountId',
            'name',
            'active',
            'allAgents',
            'agentTags',
            'allProducts',
            'assortment',
            'productFolders',
            'levels',
            'usePriceType',
            'discount',
            'specialPrice',
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function stringList(array $data, string $key): array
    {
        if (! isset($data[$key]) || ! is_array($data[$key])) {
            return [];
        }

        return array_values(array_map(static fn (mixed $value): string => (string) $value, $data[$key]));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function arrayList(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? array_values($data[$key]) : [];
    }

    /**
     * @return array<string, mixed>
     */
    private static function arrayValue(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];
    }
}
