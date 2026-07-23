<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class CurrencyFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует валюты по краткому наименованию.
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
     * Фильтрует валюты по полному наименованию.
     *
     * Шаги:
     * 1. Принимает точное значение поля `fullName`.
     * 2. Добавляет условие `fullName=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function fullName(string $value): self
    {
        return $this->where('fullName', '=', $value);
    }

    /**
     * Фильтрует валюты по цифровому коду.
     *
     * Шаги:
     * 1. Принимает точное значение поля `code`.
     * 2. Добавляет условие `code=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function code(string $value): self
    {
        return $this->where('code', '=', $value);
    }

    /**
     * Фильтрует валюты по буквенному коду.
     *
     * Шаги:
     * 1. Принимает точное значение поля `isoCode`.
     * 2. Добавляет условие `isoCode=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function isoCode(string $value): self
    {
        return $this->where('isoCode', '=', $value);
    }

    /**
     * Фильтрует валюты по архивности.
     *
     * Шаги:
     * 1. Принимает boolean-значение поля `archived`.
     * 2. Добавляет условие `archived=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function archived(bool $value): self
    {
        return $this->where('archived', '=', $value);
    }

    /**
     * Фильтрует валюты по признаку валюты учета.
     *
     * Шаги:
     * 1. Принимает boolean-значение поля `default`.
     * 2. Добавляет условие `default=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function default(bool $value): self
    {
        return $this->where('default', '=', $value);
    }

    /**
     * Фильтрует валюты с кратностью больше указанной.
     *
     * Шаги:
     * 1. Принимает минимальное значение поля `multiplicity`.
     * 2. Добавляет условие `multiplicity>value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function multiplicityGreaterThan(int $value): self
    {
        return $this->where('multiplicity', '>', $value);
    }

    /**
     * Добавляет произвольное условие filter для поля валюты.
     *
     * Шаги:
     * 1. Принимает имя поля, оператор и значение.
     * 2. Приводит значение к формату строки filter Remap.
     * 3. Добавляет условие в общий filter через `;`.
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
