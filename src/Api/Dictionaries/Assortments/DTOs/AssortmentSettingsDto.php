<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `AssortmentSettings` Remap 1.2.
 *
 * Хранит настройки справочника товаров: правила штрихкодов, уникальности кода
 * и признак общего доступа для новых элементов.
 */
final readonly class AssortmentSettingsDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?AssortmentBarcodeRulesDto $barcodeRules = null,
        public ?AssortmentUniqueCodeRulesDto $uniqueCodeRules = null,
        public ?bool $createdShared = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            barcodeRules: isset($data['barcodeRules']) && is_array($data['barcodeRules'])
                ? AssortmentBarcodeRulesDto::fromArray($data['barcodeRules'])
                : null,
            uniqueCodeRules: isset($data['uniqueCodeRules']) && is_array($data['uniqueCodeRules'])
                ? AssortmentUniqueCodeRulesDto::fromArray($data['uniqueCodeRules'])
                : null,
            createdShared: isset($data['createdShared']) ? (bool) $data['createdShared'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'barcodeRules',
                'uniqueCodeRules',
                'createdShared',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'barcodeRules' => $this->barcodeRules?->toArray(),
            'uniqueCodeRules' => $this->uniqueCodeRules?->toArray(),
            'createdShared' => $this->createdShared,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
