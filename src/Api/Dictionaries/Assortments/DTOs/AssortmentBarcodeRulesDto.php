<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO настроек правил штрихкодов ассортимента Remap 1.2.
 *
 * Хранит флаги автогенерации EAN13, весовых штрихкодов и префикс весового штрихкода.
 */
final readonly class AssortmentBarcodeRulesDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?bool $fillEAN13Barcode = null,
        public ?bool $weightBarcode = null,
        public ?int $weightBarcodePrefix = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            fillEAN13Barcode: isset($data['fillEAN13Barcode']) ? (bool) $data['fillEAN13Barcode'] : null,
            weightBarcode: isset($data['weightBarcode']) ? (bool) $data['weightBarcode'] : null,
            weightBarcodePrefix: isset($data['weightBarcodePrefix']) ? (int) $data['weightBarcodePrefix'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'fillEAN13Barcode',
                'weightBarcode',
                'weightBarcodePrefix',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'fillEAN13Barcode' => $this->fillEAN13Barcode,
            'weightBarcode' => $this->weightBarcode,
            'weightBarcodePrefix' => $this->weightBarcodePrefix,
        ]), static fn (mixed $value): bool => $value !== null);
    }
}
