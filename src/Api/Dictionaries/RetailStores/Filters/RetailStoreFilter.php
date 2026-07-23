<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class RetailStoreFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует точки продаж по имени.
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
     * Фильтрует точки продаж по активности.
     *
     * Шаги:
     * 1. Принимает boolean-значение поля `active`.
     * 2. Добавляет условие `active=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function active(bool $value): self
    {
        return $this->where('active', '=', $value);
    }

    /**
     * Фильтрует точки продаж по общему доступу.
     *
     * Шаги:
     * 1. Принимает boolean-значение поля `shared`.
     * 2. Добавляет условие `shared=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function shared(bool $value): self
    {
        return $this->where('shared', '=', $value);
    }

    /**
     * Фильтрует точки продаж по складу.
     *
     * Шаги:
     * 1. Принимает meta href склада.
     * 2. Добавляет условие `store=href` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function store(string $href): self
    {
        return $this->where('store', '=', $href);
    }

    /**
     * Фильтрует точки продаж по юрлицу.
     *
     * Шаги:
     * 1. Принимает meta href юрлица.
     * 2. Добавляет условие `organization=href` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function organization(string $href): self
    {
        return $this->where('organization', '=', $href);
    }

    /**
     * Фильтрует точки продаж, обновленные после указанной даты.
     *
     * Шаги:
     * 1. Принимает дату в формате Remap.
     * 2. Добавляет условие `updated>value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function updatedAfter(string $value): self
    {
        return $this->where('updated', '>', $value);
    }

    /**
     * Добавляет произвольное условие filter для поля точки продаж.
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
