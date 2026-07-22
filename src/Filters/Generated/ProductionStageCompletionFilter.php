<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters\Generated;

use PkmStudio\MoySkladClient\Filters\AbstractEntityFilter;

/**
 * Фильтр сущности `productionStageCompletion` из документации Remap 1.2.
 */
final readonly class ProductionStageCompletionFilter extends AbstractEntityFilter
{
    /**
     * Добавляет условие `moment=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `moment` в документации.
     * 2. Добавляет условие, где поле `moment` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function moment(mixed $value): self
    {
        return $this->eq('moment', $value);
    }
    /**
     * Добавляет условие `moment!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `moment` в документации.
     * 2. Добавляет условие, где поле `moment` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function momentNot(mixed $value): self
    {
        return $this->ne('moment', $value);
    }
    /**
     * Добавляет условие `moment>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `moment` в документации.
     * 2. Добавляет условие, где поле `moment` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function momentGreaterThan(mixed $value): self
    {
        return $this->gt('moment', $value);
    }
    /**
     * Добавляет условие `moment>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `moment` в документации.
     * 2. Добавляет условие, где поле `moment` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function momentGreaterOrEqual(mixed $value): self
    {
        return $this->gte('moment', $value);
    }
    /**
     * Добавляет условие `moment<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `moment` в документации.
     * 2. Добавляет условие, где поле `moment` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function momentLessThan(mixed $value): self
    {
        return $this->lt('moment', $value);
    }
    /**
     * Добавляет условие `moment<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `moment` в документации.
     * 2. Добавляет условие, где поле `moment` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function momentLessOrEqual(mixed $value): self
    {
        return $this->lte('moment', $value);
    }
}
