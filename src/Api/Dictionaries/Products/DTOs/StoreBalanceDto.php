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
 * DTO остатка товара по складу Remap 1.2.
 *
 * Хранит склад, количество остатка, идентификаторы и metadata строки остатка.
 */
final readonly class StoreBalanceDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $store
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?string $id = null,
        public ?string $accountId = null,
        public ?MetaDto $meta = null,
        public array $store = [],
        public ?float $quantity = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            store: isset($data['store']) && is_array($data['store']) ? $data['store'] : [],
            quantity: isset($data['quantity']) ? (float) $data['quantity'] : null,
            additionalProperties: array_diff_key($data, array_flip(['id', 'accountId', 'meta', 'store', 'quantity'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'id' => $this->id,
            'accountId' => $this->accountId,
            'meta' => $this->meta?->toArray(),
            'store' => $this->store,
            'quantity' => $this->quantity,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
