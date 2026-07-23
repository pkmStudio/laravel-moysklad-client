<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO настроек уникальности кода ассортимента Remap 1.2.
 *
 * Хранит флаги проверки уникального кода и автозаполнения уникального кода.
 */
final readonly class AssortmentUniqueCodeRulesDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?bool $checkUniqueCode = null,
        public ?bool $fillUniqueCode = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            checkUniqueCode: isset($data['checkUniqueCode']) ? (bool) $data['checkUniqueCode'] : null,
            fillUniqueCode: isset($data['fillUniqueCode']) ? (bool) $data['fillUniqueCode'] : null,
            additionalProperties: array_diff_key($data, array_flip(['checkUniqueCode', 'fillUniqueCode'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'checkUniqueCode' => $this->checkUniqueCode,
            'fillUniqueCode' => $this->fillUniqueCode,
        ]), static fn (mixed $value): bool => $value !== null);
    }
}
