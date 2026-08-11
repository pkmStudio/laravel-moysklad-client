<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class ProcessingPlanFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует техкарты по ID.
     *
     * Шаги:
     * 1. Принимает UUID техкарты.
     * 2. Добавляет условие `id=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function id(string $value): self
    {
        return $this->where('id', '=', $value);
    }

    /**
     * Фильтрует техкарты по ID учетной записи.
     *
     * Шаги:
     * 1. Принимает UUID учетной записи.
     * 2. Добавляет условие `accountId=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function accountId(string $value): self
    {
        return $this->where('accountId', '=', $value);
    }

    /**
     * Фильтрует техкарты по наименованию.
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
     * Фильтрует техкарты по коду.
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
     * Фильтрует техкарты по внешнему коду.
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
     * Фильтрует техкарты по архивному признаку.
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
     * Фильтрует техкарты по общему доступу.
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
     * Фильтрует техкарты по отделу.
     *
     * Шаги:
     * 1. Принимает href/meta-ссылку отдела.
     * 2. Добавляет условие `group=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function group(string $value): self
    {
        return $this->where('group', '=', $value);
    }

    /**
     * Фильтрует техкарты по владельцу.
     *
     * Шаги:
     * 1. Принимает href/meta-ссылку сотрудника.
     * 2. Добавляет условие `owner=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function owner(string $value): self
    {
        return $this->where('owner', '=', $value);
    }

    /**
     * Фильтрует техкарты, обновленные после указанной даты.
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
     * Фильтрует техкарты, обновленные до указанной даты.
     *
     * Шаги:
     * 1. Принимает дату в формате Remap.
     * 2. Добавляет условие `updated<value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function updatedBefore(string $value): self
    {
        return $this->where('updated', '<', $value);
    }

    /**
     * Добавляет произвольное условие filter для поля техкарты.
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
