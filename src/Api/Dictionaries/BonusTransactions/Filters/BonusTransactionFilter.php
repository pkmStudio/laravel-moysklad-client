<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class BonusTransactionFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует бонусные операции по ID.
     *
     * Шаги:
     * 1. Принимает UUID бонусной операции.
     * 2. Добавляет условие `id=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function id(string $value): self
    {
        return $this->where('id', '=', $value);
    }

    /**
     * Фильтрует бонусные операции по имени.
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
     * Фильтрует бонусные операции по частичному совпадению имени.
     *
     * Шаги:
     * 1. Принимает фрагмент поля `name`.
     * 2. Добавляет условие `name~value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function nameContains(string $value): self
    {
        return $this->where('name', '~', $value);
    }

    /**
     * Фильтрует бонусные операции по контрагенту или юрлицу.
     *
     * Шаги:
     * 1. Принимает meta href агента.
     * 2. Добавляет условие `agent=href` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function agent(string $href): self
    {
        return $this->where('agent', '=', $href);
    }

    /**
     * Фильтрует бонусные операции по бонусной программе.
     *
     * Шаги:
     * 1. Принимает meta href бонусной программы.
     * 2. Добавляет условие `bonusProgram=href` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function bonusProgram(string $href): self
    {
        return $this->where('bonusProgram', '=', $href);
    }

    /**
     * Фильтрует бонусные операции по признаку проведения.
     *
     * Шаги:
     * 1. Принимает boolean-значение поля `applicable`.
     * 2. Добавляет условие `applicable=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function applicable(bool $value): self
    {
        return $this->where('applicable', '=', $value);
    }

    /**
     * Фильтрует бонусные операции по общему доступу.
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
     * Фильтрует бонусные операции с количеством баллов больше значения.
     *
     * Шаги:
     * 1. Принимает минимальное количество бонусных баллов.
     * 2. Добавляет условие `bonusValue>value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function bonusValueGreaterThan(int $value): self
    {
        return $this->where('bonusValue', '>', $value);
    }

    /**
     * Фильтрует бонусные операции с количеством баллов меньше значения.
     *
     * Шаги:
     * 1. Принимает максимальное количество бонусных баллов.
     * 2. Добавляет условие `bonusValue<value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function bonusValueLessThan(int $value): self
    {
        return $this->where('bonusValue', '<', $value);
    }

    /**
     * Фильтрует бонусные операции, созданные после указанной даты.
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
     * Фильтрует бонусные операции, обновленные после указанной даты.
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
     * Фильтрует бонусные операции, проведенные после указанной даты.
     *
     * Шаги:
     * 1. Принимает дату в формате Remap.
     * 2. Добавляет условие `moment>value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function momentAfter(string $value): self
    {
        return $this->where('moment', '>', $value);
    }

    /**
     * Фильтрует бонусные операции по внешнему коду.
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
     * Фильтрует бонусные операции по автору последнего обновления.
     *
     * Шаги:
     * 1. Принимает uid сотрудника, например `admin@admin`.
     * 2. Добавляет условие `updatedBy=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function updatedBy(string $uid): self
    {
        return $this->where('updatedBy', '=', $uid);
    }

    /**
     * Добавляет произвольное условие filter для поля бонусной операции.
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
