<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\Support;

use PkmStudio\MoySkladClient\Exceptions\MoySkladException;

/**
 * Форматирует значения для typed filter builders Remap 1.2.
 */
final class MoySkladFilterValue
{
    public static function format(string|int|float|bool $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        if (str_contains($value, ';') || str_contains($value, "\n") || str_contains($value, "\r")) {
            throw new MoySkladException('Значение filter содержит разделитель Remap. Передайте готовую filter-строку вручную, если это намеренное условие.');
        }

        return $value;
    }
}
