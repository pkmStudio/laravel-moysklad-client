<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\Support;

use Countable;
use PkmStudio\MoySkladClient\Exceptions\MoySkladException;

/**
 * Helper нормализации query-параметров Remap 1.2.
 */
final class MoySkladQuery
{
    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    public static function normalize(array $query): array
    {
        $normalized = array_filter(
            array_map(
                static fn (mixed $value): mixed => $value instanceof \Stringable ? (string) $value : $value,
                $query,
            ),
            static fn (mixed $value): bool => $value !== null && $value !== '',
        );

        self::assertPagination($normalized);
        self::assertExpand($normalized['expand'] ?? null);
        self::assertFields($normalized['fields'] ?? null);

        return $normalized;
    }

    public static function assertBatchSize(Countable $payload): void
    {
        $maxItems = (int) config('moysklad-client.payload.max_array_items', 1000);

        if ($maxItems > 0 && count($payload) > $maxItems) {
            throw new MoySkladException(
                "МойСклад: batch payload содержит ".count($payload)." элементов, максимум {$maxItems}."
            );
        }
    }

    /**
     * @param array<string, mixed> $query
     */
    private static function assertPagination(array $query): void
    {
        if (isset($query['limit']) && (int) $query['limit'] < 0) {
            throw new MoySkladException('МойСклад: query limit не может быть отрицательным.');
        }

        if (isset($query['offset']) && (int) $query['offset'] < 0) {
            throw new MoySkladException('МойСклад: query offset не может быть отрицательным.');
        }

        if (! isset($query['limit'])) {
            return;
        }

        if (((isset($query['expand']) && $query['expand'] !== '') || (isset($query['fields']) && $query['fields'] !== ''))
            && (int) $query['limit'] > 100
        ) {
            throw new MoySkladException(
                'МойСклад: query limit должен быть <= 100 при использовании expand или fields.'
            );
        }
    }

    private static function assertExpand(mixed $expand): void
    {
        if (! is_string($expand) || $expand === '') {
            return;
        }

        foreach (explode(',', $expand) as $path) {
            $path = trim($path);

            if ($path === '') {
                continue;
            }

            if (substr_count($path, '.') + 1 > 3) {
                throw new MoySkladException('МойСклад: глубина expand не должна быть больше 3.');
            }
        }
    }

    private static function assertFields(mixed $fields): void
    {
        if (! is_string($fields) || $fields === '') {
            return;
        }

        if (str_contains($fields, ',') || str_contains($fields, ';')) {
            throw new MoySkladException('МойСклад: query fields должен содержать одно поле.');
        }
    }
}

