<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Common\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use ReflectionClass;

/**
 * Базовый DTO документов Remap 1.2.
 *
 * Хранит общую механику гидратации предметных DTO документов: явно описанные
 * поля приводятся к типам, неизвестные поля сохраняются без потерь.
 */
abstract readonly class AbstractDocumentDto implements MoySkladDtoInterface
{
    /** @var array<string, string> */
    protected const array FIELD_TYPES = [];

    /** @var array<string, class-string<MoySkladDtoInterface>> */
    protected const array FIELD_CASTS = [];

    public static function fromArray(array $data): static
    {
        $args = [];

        foreach (static::FIELD_TYPES as $field => $type) {
            $args[$field] = array_key_exists($field, $data)
                ? static::castValue($field, $type, $data[$field])
                : static::emptyValue($type);
        }

        $args['additionalProperties'] = array_diff_key($data, array_flip(array_keys(static::FIELD_TYPES)));

        return new static(...$args);
    }

    public function toArray(): array
    {
        $data = $this->additionalProperties();

        foreach (static::FIELD_TYPES as $field => $type) {
            $value = $this->{$field};

            if ($value instanceof MoySkladDtoInterface || $value instanceof MoySkladDtoCollection) {
                $value = $value->toArray();
            }

            if ($value !== null && $value !== []) {
                $data[$field] = $value;
            }
        }

        return $data;
    }

    protected static function castValue(string $field, string $type, mixed $value): mixed
    {
        if ($value === null) {
            return null;
        }

        $castClass = static::FIELD_CASTS[$field] ?? null;

        if ($castClass !== null && is_array($value)) {
            return $castClass::fromArray($value);
        }

        return match ($type) {
            'string' => (string) $value,
            'int' => (int) $value,
            'float' => (float) $value,
            'bool' => (bool) $value,
            'array' => is_array($value) ? $value : [],
            default => $value,
        };
    }

    protected static function emptyValue(string $type): mixed
    {
        return $type === 'array' ? [] : null;
    }

    /**
     * @return array<string, mixed>
     */
    private function additionalProperties(): array
    {
        $reflection = new ReflectionClass($this);

        if (! $reflection->hasProperty('additionalProperties')) {
            return [];
        }

        $property = $reflection->getProperty('additionalProperties');
        $property->setAccessible(true);

        $value = $property->getValue($this);

        return is_array($value) ? $value : [];
    }
}
