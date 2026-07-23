<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

/**
 * DTO схемы `Currency` Remap 1.2.
 *
 * Хранит валюту: краткое и полное имя, цифровой код, курс, признаки системной
 * и основной валюты, единицы измерения и metadata.
 */
final readonly class CurrencyDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $majorUnit
     * @param array<string, mixed> $minorUnit
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?bool $system = null,
        public ?string $name = null,
        public ?string $fullName = null,
        public ?string $code = null,
        public ?string $isoCode = null,
        public ?int $multiplicity = null,
        public ?float $rate = null,
        public ?float $margin = null,
        public ?bool $indirect = null,
        public ?string $rateUpdateType = null,
        public ?bool $archived = null,
        public ?bool $default = null,
        public array $majorUnit = [],
        public array $minorUnit = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            system: isset($data['system']) ? (bool) $data['system'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            fullName: isset($data['fullName']) ? (string) $data['fullName'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            isoCode: isset($data['isoCode']) ? (string) $data['isoCode'] : null,
            multiplicity: isset($data['multiplicity']) ? (int) $data['multiplicity'] : null,
            rate: isset($data['rate']) ? (float) $data['rate'] : null,
            margin: isset($data['margin']) ? (float) $data['margin'] : null,
            indirect: isset($data['indirect']) ? (bool) $data['indirect'] : null,
            rateUpdateType: isset($data['rateUpdateType']) ? (string) $data['rateUpdateType'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            default: isset($data['default']) ? (bool) $data['default'] : null,
            majorUnit: isset($data['majorUnit']) && is_array($data['majorUnit']) ? $data['majorUnit'] : [],
            minorUnit: isset($data['minorUnit']) && is_array($data['minorUnit']) ? $data['minorUnit'] : [],
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'system',
                'name',
                'fullName',
                'code',
                'isoCode',
                'multiplicity',
                'rate',
                'margin',
                'indirect',
                'rateUpdateType',
                'archived',
                'default',
                'majorUnit',
                'minorUnit',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'system' => $this->system,
            'name' => $this->name,
            'fullName' => $this->fullName,
            'code' => $this->code,
            'isoCode' => $this->isoCode,
            'multiplicity' => $this->multiplicity,
            'rate' => $this->rate,
            'margin' => $this->margin,
            'indirect' => $this->indirect,
            'rateUpdateType' => $this->rateUpdateType,
            'archived' => $this->archived,
            'default' => $this->default,
            'majorUnit' => $this->majorUnit,
            'minorUnit' => $this->minorUnit,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
