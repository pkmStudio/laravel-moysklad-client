<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PaymentIns\Filters;

use PkmStudio\MoySkladClient\Api\Documents\Common\Filters\DocumentFilter;

/**
 * Filter builder для `PaymentIn` Remap 1.2.
 *
 * Хранит документированные условия фильтрации входящий платеж и наследует
 * типовые условия документов из `DocumentFilter`.
 */
final class PaymentInFilter extends DocumentFilter
{

    /**
     * Фильтрует входящий платеж по внешнему коду.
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
     * Фильтрует входящий платеж по коду.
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
     * Фильтрует входящий платеж по владельцу.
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
     * Фильтрует входящий платеж по отделу.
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
     * Фильтрует входящий платеж по договору.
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
