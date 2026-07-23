<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Employees\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class EmployeeFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует сотрудников по имени.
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
     * Фильтрует сотрудников по email.
     *
     * Шаги:
     * 1. Принимает точное значение поля `email`.
     * 2. Добавляет условие `email=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function email(string $value): self
    {
        return $this->where('email', '=', $value);
    }

    /**
     * Фильтрует сотрудников по телефону.
     *
     * Шаги:
     * 1. Принимает точное значение поля `phone`.
     * 2. Добавляет условие `phone=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function phone(string $value): self
    {
        return $this->where('phone', '=', $value);
    }

    /**
     * Фильтрует сотрудников по архивному признаку.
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
     * Фильтрует сотрудников по общему доступу.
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
     * Добавляет произвольное условие filter для поля сотрудника.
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
