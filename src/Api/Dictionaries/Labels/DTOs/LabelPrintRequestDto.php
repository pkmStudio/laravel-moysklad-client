<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Labels\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `LabelPrintRequest` Remap 1.2.
 *
 * Хранит параметры печати этикеток: юрлицо, количество, цену продажи и шаблон печатной формы.
 */
final readonly class LabelPrintRequestDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaReferenceDto $organization = null,
        public ?int $count = null,
        public ?SalePriceDto $salePrice = null,
        public ?MetaReferenceDto $template = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            organization: isset($data['organization']) && is_array($data['organization'])
                ? MetaReferenceDto::fromArray($data['organization'])
                : null,
            count: isset($data['count']) ? (int) $data['count'] : null,
            salePrice: isset($data['salePrice']) && is_array($data['salePrice'])
                ? SalePriceDto::fromArray($data['salePrice'])
                : null,
            template: isset($data['template']) && is_array($data['template'])
                ? MetaReferenceDto::fromArray($data['template'])
                : null,
            additionalProperties: array_diff_key($data, array_flip([
                'organization',
                'count',
                'salePrice',
                'template',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'organization' => $this->organization?->toArray(),
            'count' => $this->count,
            'salePrice' => $this->salePrice?->toArray(),
            'template' => $this->template?->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
