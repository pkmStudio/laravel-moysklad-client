<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Common\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

/**
 * Базовый filter builder для документов Remap 1.2.
 *
 * Хранит строку `filter` и типовые условия документов: `id`, `name`,
 * `moment`, `updated`, `applicable`, `agent`, `organization`, `state.name`.
 */
class DocumentFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): static
    {
        return new static;
    }

    /**
     * Фильтрует документы по ID.
     *
     * Шаги:
     * 1. Принимает UUID документа.
     * 2. Добавляет условие `id=value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function id(string $value): static
    {
        return $this->where('id', '=', $value);
    }

    /**
     * Фильтрует документы по названию.
     *
     * Шаги:
     * 1. Принимает номер или имя документа.
     * 2. Добавляет условие `name=value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function name(string $value): static
    {
        return $this->where('name', '=', $value);
    }

    /**
     * Фильтрует документы по контрагенту.
     *
     * Шаги:
     * 1. Принимает href/meta-ссылку контрагента.
     * 2. Добавляет условие `agent=value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function agent(string $value): static
    {
        return $this->where('agent', '=', $value);
    }

    /**
     * Фильтрует документы по юрлицу.
     *
     * Шаги:
     * 1. Принимает href/meta-ссылку юрлица.
     * 2. Добавляет условие `organization=value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function organization(string $value): static
    {
        return $this->where('organization', '=', $value);
    }

    /**
     * Фильтрует документы по складу.
     *
     * Шаги:
     * 1. Принимает href/meta-ссылку склада.
     * 2. Добавляет условие `store=value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function store(string $value): static
    {
        return $this->where('store', '=', $value);
    }

    /**
     * Фильтрует документы по проекту.
     *
     * Шаги:
     * 1. Принимает href/meta-ссылку проекта.
     * 2. Добавляет условие `project=value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function project(string $value): static
    {
        return $this->where('project', '=', $value);
    }

    /**
     * Фильтрует документы по названию статуса.
     *
     * Шаги:
     * 1. Принимает название статуса документа.
     * 2. Добавляет условие `state.name=value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function stateName(string $value): static
    {
        return $this->where('state.name', '=', $value);
    }

    /**
     * Фильтрует проведенные или непроведенные документы.
     *
     * Шаги:
     * 1. Принимает boolean-значение поля `applicable`.
     * 2. Добавляет условие `applicable=true|false`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function applicable(bool $value): static
    {
        return $this->where('applicable', '=', $value);
    }

    /**
     * Фильтрует документы после даты документа.
     *
     * Шаги:
     * 1. Принимает дату в формате Remap.
     * 2. Добавляет условие `moment>value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function momentAfter(string $value): static
    {
        return $this->where('moment', '>', $value);
    }

    /**
     * Фильтрует документы до даты документа.
     *
     * Шаги:
     * 1. Принимает дату в формате Remap.
     * 2. Добавляет условие `moment<value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function momentBefore(string $value): static
    {
        return $this->where('moment', '<', $value);
    }

    /**
     * Фильтрует документы, обновленные после указанной даты.
     *
     * Шаги:
     * 1. Принимает дату в формате Remap.
     * 2. Добавляет условие `updated>value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function updatedAfter(string $value): static
    {
        return $this->where('updated', '>', $value);
    }

    /**
     * Добавляет произвольное условие filter для поля документа.
     *
     * Шаги:
     * 1. Принимает имя поля, оператор и значение.
     * 2. Форматирует boolean как `true`/`false`.
     * 3. Добавляет условие в строку filter.
     */
    public function where(string $field, string $operator, string|int|float|bool $value): static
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
