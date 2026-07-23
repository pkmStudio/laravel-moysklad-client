<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class CounterpartyFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует контрагентов по наименованию.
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
     * Фильтрует контрагентов по коду.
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
     * Фильтрует контрагентов по внешнему коду.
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
     * Фильтрует контрагентов по полному наименованию.
     *
     * Шаги:
     * 1. Принимает точное значение поля `legalTitle`.
     * 2. Добавляет условие `legalTitle=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function legalTitle(string $value): self
    {
        return $this->where('legalTitle', '=', $value);
    }

    /**
     * Фильтрует контрагентов по ИНН.
     *
     * Шаги:
     * 1. Принимает точное значение поля `inn`.
     * 2. Добавляет условие `inn=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function inn(string $value): self
    {
        return $this->where('inn', '=', $value);
    }

    /**
     * Фильтрует контрагентов по архивности.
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
     * Фильтрует контрагентов по общему доступу.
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
     * Фильтрует контрагентов по типу.
     *
     * Шаги:
     * 1. Принимает значение поля `companyType`.
     * 2. Добавляет условие `companyType=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function companyType(string $value): self
    {
        return $this->where('companyType', '=', $value);
    }

    /**
     * Фильтрует контрагентов по номеру дисконтной карты.
     *
     * Шаги:
     * 1. Принимает значение поля `discountCardNumber`.
     * 2. Добавляет условие `discountCardNumber=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function discountCardNumber(string $value): self
    {
        return $this->where('discountCardNumber', '=', $value);
    }

    /**
     * Фильтрует контрагентов, обновленных после указанной даты.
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
     * Добавляет произвольное условие filter для поля контрагента.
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
