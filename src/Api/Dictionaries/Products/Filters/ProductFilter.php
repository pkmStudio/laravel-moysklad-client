<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Products\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class ProductFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует товары по архивности.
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
     * Исключает товары по архивности.
     *
     * Шаги:
     * 1. Принимает boolean-значение поля `archived`.
     * 2. Добавляет условие `archived!=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function archivedNot(bool $value): self
    {
        return $this->where('archived', '!=', $value);
    }

    /**
     * Фильтрует товары по артикулу.
     *
     * Шаги:
     * 1. Принимает точное значение поля `article`.
     * 2. Добавляет условие `article=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function article(string $value): self
    {
        return $this->where('article', '=', $value);
    }

    /**
     * Исключает товары по артикулу.
     *
     * Шаги:
     * 1. Принимает точное значение поля `article`.
     * 2. Добавляет условие `article!=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function articleNot(string $value): self
    {
        return $this->where('article', '!=', $value);
    }

    /**
     * Фильтрует товары, у которых артикул содержит строку.
     *
     * Шаги:
     * 1. Принимает часть значения поля `article`.
     * 2. Добавляет условие `article~value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function articleContains(string $value): self
    {
        return $this->where('article', '~', $value);
    }

    /**
     * Фильтрует товары, у которых артикул начинается со строки.
     *
     * Шаги:
     * 1. Принимает начало значения поля `article`.
     * 2. Добавляет условие `article~=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function articleStartsWith(string $value): self
    {
        return $this->where('article', '~=', $value);
    }

    /**
     * Фильтрует товары, у которых артикул заканчивается строкой.
     *
     * Шаги:
     * 1. Принимает окончание значения поля `article`.
     * 2. Добавляет условие `article=~value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function articleEndsWith(string $value): self
    {
        return $this->where('article', '=~', $value);
    }

    /**
     * Фильтрует товары по коду.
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
     * Фильтрует товары по внешнему коду.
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
     * Фильтрует товары по ID.
     *
     * Шаги:
     * 1. Принимает UUID товара.
     * 2. Добавляет условие `id=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function id(string $value): self
    {
        return $this->where('id', '=', $value);
    }

    /**
     * Фильтрует товары по имени.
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
     * Фильтрует товары, у которых имя содержит строку.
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
     * Фильтрует товары по имени группы.
     *
     * Шаги:
     * 1. Принимает значение поля `pathName`.
     * 2. Добавляет условие `pathName=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function pathName(string $value): self
    {
        return $this->where('pathName', '=', $value);
    }

    /**
     * Фильтрует товары по общему доступу.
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
     * Фильтрует товары по ID синхронизации.
     *
     * Шаги:
     * 1. Принимает UUID поля `syncId`.
     * 2. Добавляет условие `syncId=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function syncId(string $value): self
    {
        return $this->where('syncId', '=', $value);
    }

    /**
     * Фильтрует товары, обновленные после указанной даты.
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
     * Добавляет произвольное условие filter для поля товара.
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
