<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters\Generated;

use PkmStudio\MoySkladClient\Filters\AbstractEntityFilter;

/**
 * Фильтр сущности `taxrate` из документации Remap 1.2.
 */
final readonly class TaxrateFilter extends AbstractEntityFilter
{
    /**
     * Добавляет условие `archived=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `archived` в документации.
     * 2. Добавляет условие, где поле `archived` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function archived(mixed $value): self
    {
        return $this->eq('archived', $value);
    }
    /**
     * Добавляет условие `archived!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `archived` в документации.
     * 2. Добавляет условие, где поле `archived` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function archivedNot(mixed $value): self
    {
        return $this->ne('archived', $value);
    }
    /**
     * Добавляет условие `group=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `group` в документации.
     * 2. Добавляет условие, где поле `group` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function group(mixed $value): self
    {
        return $this->eq('group', $value);
    }
    /**
     * Добавляет условие `group!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `group` в документации.
     * 2. Добавляет условие, где поле `group` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function groupNot(mixed $value): self
    {
        return $this->ne('group', $value);
    }
    /**
     * Добавляет условие `owner=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `owner` в документации.
     * 2. Добавляет условие, где поле `owner` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function owner(mixed $value): self
    {
        return $this->eq('owner', $value);
    }
    /**
     * Добавляет условие `owner!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `owner` в документации.
     * 2. Добавляет условие, где поле `owner` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function ownerNot(mixed $value): self
    {
        return $this->ne('owner', $value);
    }
}
