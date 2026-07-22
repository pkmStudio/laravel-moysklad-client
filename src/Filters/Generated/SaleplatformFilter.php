<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters\Generated;

use PkmStudio\MoySkladClient\Filters\AbstractEntityFilter;

/**
 * Фильтр сущности `saleplatform` из документации Remap 1.2.
 */
final readonly class SaleplatformFilter extends AbstractEntityFilter
{
    /**
     * Добавляет условие `id=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `id` в документации.
     * 2. Добавляет условие, где поле `id` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function id(mixed $value): self
    {
        return $this->eq('id', $value);
    }
    /**
     * Добавляет условие `id!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `id` в документации.
     * 2. Добавляет условие, где поле `id` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function idNot(mixed $value): self
    {
        return $this->ne('id', $value);
    }
    /**
     * Добавляет условие `salePlatformGroup=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `salePlatformGroup` в документации.
     * 2. Добавляет условие, где поле `salePlatformGroup` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function salePlatformGroup(mixed $value): self
    {
        return $this->eq('salePlatformGroup', $value);
    }
    /**
     * Добавляет условие `salePlatformGroup!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `salePlatformGroup` в документации.
     * 2. Добавляет условие, где поле `salePlatformGroup` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function salePlatformGroupNot(mixed $value): self
    {
        return $this->ne('salePlatformGroup', $value);
    }
}
