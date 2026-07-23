<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class CashierFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует кассиров по ID.
     *
     * Шаги:
     * 1. Принимает UUID кассира.
     * 2. Добавляет условие `id=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function id(string $value): self
    {
        return $this->where('id', '=', $value);
    }

    /**
     * Фильтрует кассиров по сотруднику.
     *
     * Шаги:
     * 1. Принимает meta href сотрудника.
     * 2. Добавляет условие `employee=href` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function employee(string $href): self
    {
        return $this->where('employee', '=', $href);
    }

    /**
     * Добавляет произвольное условие filter для поля кассира.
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
