<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Things\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class ThingFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует серийные номера по ID.
     *
     * Шаги:
     * 1. Принимает UUID серийного номера.
     * 2. Добавляет условие `id=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function id(string $value): self
    {
        return $this->where('id', '=', $value);
    }

    /**
     * Фильтрует серийные номера по значению номера.
     *
     * Шаги:
     * 1. Принимает точное значение поля `name`.
     * 2. Добавляет условие `name=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function name(string $value): self
    {
        return $this->where('name', '=', $value);
    }

    /**
     * Фильтрует серийные номера, у которых значение содержит строку.
     *
     * Шаги:
     * 1. Принимает часть значения поля `name`.
     * 2. Добавляет условие `name~value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function nameContains(string $value): self
    {
        return $this->where('name', '~', $value);
    }

    /**
     * Фильтрует серийные номера, у которых описание содержит строку.
     *
     * Шаги:
     * 1. Принимает часть значения поля `description`.
     * 2. Добавляет условие `description~value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function descriptionContains(string $value): self
    {
        return $this->where('description', '~', $value);
    }

    /**
     * Добавляет произвольное условие filter для поля серийного номера.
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
