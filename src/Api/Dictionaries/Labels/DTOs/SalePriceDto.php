<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Labels\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO цены продажи для печати этикеток Remap 1.2.
 *
 * Хранит ссылку на тип цены, который будет использован при формировании печатной формы.
 */
final readonly class SalePriceDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaReferenceDto $priceType = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            priceType: isset($data['priceType']) && is_array($data['priceType'])
                ? MetaReferenceDto::fromArray($data['priceType'])
                : null,
            additionalProperties: array_diff_key($data, array_flip(['priceType'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'priceType' => $this->priceType?->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
