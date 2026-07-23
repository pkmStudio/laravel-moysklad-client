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
 * DTO компонента комплекта Remap 1.2.
 *
 * Хранит количество компонента, ссылку на ассортимент и служебные metadata поля.
 */
final readonly class BundleComponentDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $assortment
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?float $quantity = null,
        public array $assortment = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            quantity: isset($data['quantity']) ? (float) $data['quantity'] : null,
            assortment: isset($data['assortment']) && is_array($data['assortment']) ? $data['assortment'] : [],
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'quantity',
                'assortment',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'quantity' => $this->quantity,
            'assortment' => $this->assortment,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
