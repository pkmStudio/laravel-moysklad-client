<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class SalePlatformFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует площадки для продаж по ID.
     *
     * Шаги:
     * 1. Принимает точное значение поля `id`.
     * 2. Добавляет условие `id=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function id(string $value): self
    {
        return $this->where('id', '=', $value);
    }

    /**
     * Фильтрует площадки для продаж по группе площадок.
     *
     * Шаги:
     * 1. Принимает значение enum поля `salePlatformGroup`.
     * 2. Добавляет условие `salePlatformGroup=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function salePlatformGroup(string $value): self
    {
        return $this->where('salePlatformGroup', '=', $value);
    }

    /**
     * Добавляет произвольное условие filter для площадки продаж.
     *
     * Шаги:
     * 1. Принимает имя поля, оператор и значение.
     * 2. Форматирует boolean-значения как `true`/`false`.
     * 3. Добавляет условие в строку filter и возвращает текущий builder.
     */
    public function where(string $field, string $operator, string|int|float|bool $value): self
    {
        $this->parts[] = $field.$operator.$this->format($value);

        return $this;
    }

    public function __toString(): string
    {
        return implode(';', $this->parts);
    }

    private function format(string|int|float|bool $value): string
    {
        return match (true) {
            is_bool($value) => $value ? 'true' : 'false',
            default => (string) $value,
        };
    }
}
