<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class TaskFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует задачи по ID.
     *
     * Шаги:
     * 1. Принимает UUID задачи.
     * 2. Добавляет условие `id=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function id(string $value): self
    {
        return $this->where('id', '=', $value);
    }

    /**
     * Фильтрует задачи по ответственному сотруднику.
     *
     * Шаги:
     * 1. Принимает href/meta-ссылку сотрудника.
     * 2. Добавляет условие `assignee=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function assignee(string $value): self
    {
        return $this->where('assignee', '=', $value);
    }

    /**
     * Фильтрует задачи по автору.
     *
     * Шаги:
     * 1. Принимает href/meta-ссылку сотрудника.
     * 2. Добавляет условие `author=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function author(string $value): self
    {
        return $this->where('author', '=', $value);
    }

    /**
     * Фильтрует задачи по признаку выполнения.
     *
     * Шаги:
     * 1. Принимает boolean-значение поля `done`.
     * 2. Добавляет условие `done=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function done(bool $value): self
    {
        return $this->where('done', '=', $value);
    }

    /**
     * Фильтрует задачи по контрагенту или юрлицу.
     *
     * Шаги:
     * 1. Принимает href/meta-ссылку связанного агента.
     * 2. Добавляет условие `agent=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function agent(string $value): self
    {
        return $this->where('agent', '=', $value);
    }

    /**
     * Фильтрует задачи по связанному документу.
     *
     * Шаги:
     * 1. Принимает href/meta-ссылку документа.
     * 2. Добавляет условие `operation=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function operation(string $value): self
    {
        return $this->where('operation', '=', $value);
    }

    /**
     * Фильтрует задачи по названию типа задачи.
     *
     * Шаги:
     * 1. Принимает название типа задачи.
     * 2. Добавляет условие `state.name=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function stateName(string $value): self
    {
        return $this->where('state.name', '=', $value);
    }

    /**
     * Фильтрует задачи, созданные после указанной даты.
     *
     * Шаги:
     * 1. Принимает дату в формате Remap.
     * 2. Добавляет условие `created>value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function createdAfter(string $value): self
    {
        return $this->where('created', '>', $value);
    }

    /**
     * Фильтрует задачи со сроком до указанной даты.
     *
     * Шаги:
     * 1. Принимает дату в формате Remap.
     * 2. Добавляет условие `dueToDate<value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function dueToDateBefore(string $value): self
    {
        return $this->where('dueToDate', '<', $value);
    }

    /**
     * Фильтрует задачи, обновленные после указанной даты.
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
     * Добавляет произвольное условие filter для поля задачи.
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
