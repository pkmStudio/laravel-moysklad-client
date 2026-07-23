<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class CustomEntityElementFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует элементы пользовательского справочника по ID.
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
     * Фильтрует элементы пользовательского справочника по имени.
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
     * Фильтрует элементы, у которых имя содержит строку.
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
     * Фильтрует элементы пользовательского справочника по коду.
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
     * Фильтрует элементы по описанию.
     *
     * Шаги:
     * 1. Принимает точное значение поля `description`.
     * 2. Добавляет условие `description=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function description(string $value): self
    {
        return $this->where('description', '=', $value);
    }

    /**
     * Фильтрует элементы пользовательского справочника по внешнему коду.
     *
     * Шаги:
     * 1. Принимает точное значение поля `externalCode`.
     * 2. Добавляет условие `externalCode=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function externalCode(string $value): self
    {
        return $this->where('externalCode', '=', $value);
    }

    /**
     * Фильтрует элементы, обновленные после указанной даты.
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
     * Добавляет произвольное условие filter для поля элемента.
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
