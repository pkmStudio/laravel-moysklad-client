<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Prepayments\Filters;

use PkmStudio\MoySkladClient\Api\Documents\Common\Filters\DocumentFilter;

/**
 * Filter builder для `Prepayment` Remap 1.2.
 *
 * Хранит документированные условия фильтрации предоплату и наследует
 * типовые условия документов из `DocumentFilter`.
 */
final class PrepaymentFilter extends DocumentFilter
{

    /**
     * Фильтрует предоплату по внешнему коду.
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
     * Фильтрует предоплату по коду.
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

}
