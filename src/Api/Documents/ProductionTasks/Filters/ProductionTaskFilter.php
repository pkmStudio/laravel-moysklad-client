<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\ProductionTasks\Filters;

use PkmStudio\MoySkladClient\Api\Documents\Common\Filters\DocumentFilter;

/**
 * Filter builder для `ProductionTask` Remap 1.2.
 *
 * Хранит документированные условия фильтрации производственное задание и наследует
 * типовые условия документов из `DocumentFilter`.
 */
final class ProductionTaskFilter extends DocumentFilter
{

    /**
     * Фильтрует производственное задание по внешнему коду.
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
     * Фильтрует производственное задание по коду.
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
