<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Traits;

/**
 * Утилиты для маскировки секретов перед логированием.
 */
trait HidesTokensInLogs
{
    /**
     * Маскирует Bearer-токен и поля с именем `*token*` перед записью в лог.
     *
     * @param  array<array-key, mixed>  $context
     * @return array<array-key, mixed>
     */
    protected function sanitizeForLog(array $context): array
    {
        array_walk_recursive($context, static function (mixed &$value, int|string $key): void {
            if (is_string($key) && str_contains(strtolower((string) $key), 'token')) {
                $value = '***';

                return;
            }

            if (is_string($value) && str_contains($value, 'Bearer ')) {
                $value = (string) preg_replace('/Bearer\s+\S+/', 'Bearer ***', $value);
            }
        });

        return $context;
    }
}
