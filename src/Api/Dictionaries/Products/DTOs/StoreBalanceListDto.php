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
 * DTO списка остатков товара по складам Remap 1.2.
 *
 * Хранит постраничную метаинформацию и коллекцию складских остатков в `rows`.
 *
 * @property-read MoySkladDtoCollection<StoreBalanceDto> $rows
 */
final readonly class StoreBalanceListDto implements MoySkladDtoInterface
{
    /**
     * @param MoySkladDtoCollection<StoreBalanceDto> $rows
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaListDto $meta = null,
        public MoySkladDtoCollection $rows = new MoySkladDtoCollection,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaListDto::fromArray($data['meta']) : null,
            rows: MoySkladDtoCollection::fromRows(
                StoreBalanceDto::class,
                isset($data['rows']) && is_array($data['rows']) ? $data['rows'] : [],
            ),
            additionalProperties: array_diff_key($data, array_flip(['meta', 'rows'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'rows' => $this->rows->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
