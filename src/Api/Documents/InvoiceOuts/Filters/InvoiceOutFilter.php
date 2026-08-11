<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\Filters;

use PkmStudio\MoySkladClient\Api\Documents\Common\Filters\DocumentFilter;

/**
 * Filter builder для `InvoiceOut` Remap 1.2.
 *
 * Хранит документированные условия фильтрации счет покупателю и наследует
 * типовые условия документов из `DocumentFilter`.
 */
final class InvoiceOutFilter extends DocumentFilter
{

    /**
     * Фильтрует счет покупателю по внешнему коду.
     *
     * Шаги:
     * 1. Принимает значение поля `externalCode`.
     * 2. Добавляет условие `externalCode=value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function externalCode(string $value): static
    {
        return $this->where('externalCode', '=', $value);
    }


    /**
     * Фильтрует счет покупателю по коду.
     *
     * Шаги:
     * 1. Принимает значение поля `code`.
     * 2. Добавляет условие `code=value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function code(string $value): static
    {
        return $this->where('code', '=', $value);
    }


    /**
     * Фильтрует счет покупателю по владельцу.
     *
     * Шаги:
     * 1. Принимает значение поля `owner`.
     * 2. Добавляет условие `owner=value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function owner(string $value): static
    {
        return $this->where('owner', '=', $value);
    }


    /**
     * Фильтрует счет покупателю по отделу.
     *
     * Шаги:
     * 1. Принимает значение поля `group`.
     * 2. Добавляет условие `group=value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function group(string $value): static
    {
        return $this->where('group', '=', $value);
    }


    /**
     * Фильтрует счет покупателю по договору.
     *
     * Шаги:
     * 1. Принимает значение поля `contract`.
     * 2. Добавляет условие `contract=value`.
     * 3. Возвращает текущий builder для цепочки вызовов.
     */
    public function contract(string $value): static
    {
        return $this->where('contract', '=', $value);
    }

}
