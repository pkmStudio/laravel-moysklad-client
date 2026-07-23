<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class AssortmentFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует ассортимент по ID.
     *
     * Шаги:
     * 1. Принимает UUID позиции ассортимента.
     * 2. Добавляет условие `id=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function id(string $value): self
    {
        return $this->where('id', '=', $value);
    }

    /**
     * Фильтрует ассортимент по имени.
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
     * Фильтрует ассортимент, у которого имя содержит строку.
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
     * Фильтрует ассортимент по коду.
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
     * Фильтрует ассортимент по внешнему коду.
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
     * Фильтрует ассортимент по описанию.
     *
     * Шаги:
     * 1. Принимает часть описания.
     * 2. Добавляет условие `description~value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function descriptionContains(string $value): self
    {
        return $this->where('description', '~', $value);
    }

    /**
     * Фильтрует ассортимент по архивному признаку.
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
     * Фильтрует ассортимент по штрихкоду.
     *
     * Шаги:
     * 1. Принимает точное значение штрихкода.
     * 2. Добавляет условие `barcode=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function barcode(string $value): self
    {
        return $this->where('barcode', '=', $value);
    }

    /**
     * Фильтрует ассортимент по владельцу-отделу.
     *
     * Шаги:
     * 1. Принимает meta href отдела.
     * 2. Добавляет условие `group=href` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function group(string $href): self
    {
        return $this->where('group', '=', $href);
    }

    /**
     * Фильтрует ассортимент по группе товаров.
     *
     * Шаги:
     * 1. Принимает meta href группы товаров.
     * 2. Добавляет условие `productFolder=href` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function productFolder(string $href): self
    {
        return $this->where('productFolder', '=', $href);
    }

    /**
     * Управляет учетом вложенных подгрупп для фильтра `productFolder`.
     *
     * Шаги:
     * 1. Принимает boolean-значение параметра `withSubFolders`.
     * 2. Добавляет условие `withSubFolders=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function withSubFolders(bool $value): self
    {
        return $this->where('withSubFolders', '=', $value);
    }

    /**
     * Фильтрует ассортимент по поставщику.
     *
     * Шаги:
     * 1. Принимает meta href контрагента или организации.
     * 2. Добавляет условие `supplier=href` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function supplier(string $href): self
    {
        return $this->where('supplier', '=', $href);
    }

    /**
     * Фильтрует ассортимент по типу сущности.
     *
     * Шаги:
     * 1. Принимает тип сущности: `product`, `service`, `bundle`, `variant` или `consignment`.
     * 2. Добавляет условие `type=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function type(string $value): self
    {
        return $this->where('type', '=', $value);
    }

    /**
     * Добавляет поисковый filter `search=value`.
     *
     * Шаги:
     * 1. Принимает строку префиксного поиска.
     * 2. Добавляет условие `search=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function searchFilter(string $value): self
    {
        return $this->where('search', '=', $value);
    }

    /**
     * Фильтрует ассортимент, обновленный после указанной даты.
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
     * Фильтрует ассортимент, обновленный до указанной даты.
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
     * Добавляет произвольное условие filter для поля ассортимента.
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
