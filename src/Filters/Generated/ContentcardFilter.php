<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters\Generated;

use PkmStudio\MoySkladClient\Filters\AbstractEntityFilter;

/**
 * Фильтр сущности `contentcard` из документации Remap 1.2.
 */
final readonly class ContentcardFilter extends AbstractEntityFilter
{
    /**
     * Добавляет условие `accountId=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `accountId` в документации.
     * 2. Добавляет условие, где поле `accountId` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function accountId(mixed $value): self
    {
        return $this->eq('accountId', $value);
    }
    /**
     * Добавляет условие `accountId!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `accountId` в документации.
     * 2. Добавляет условие, где поле `accountId` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function accountIdNot(mixed $value): self
    {
        return $this->ne('accountId', $value);
    }
    /**
     * Добавляет условие `assortment=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `assortment` в документации.
     * 2. Добавляет условие, где поле `assortment` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function assortment(mixed $value): self
    {
        return $this->eq('assortment', $value);
    }
    /**
     * Добавляет условие `assortment!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `assortment` в документации.
     * 2. Добавляет условие, где поле `assortment` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function assortmentNot(mixed $value): self
    {
        return $this->ne('assortment', $value);
    }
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
     * Добавляет условие `salePlatform=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `salePlatform` в документации.
     * 2. Добавляет условие, где поле `salePlatform` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function salePlatform(mixed $value): self
    {
        return $this->eq('salePlatform', $value);
    }
    /**
     * Добавляет условие `salePlatform!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `salePlatform` в документации.
     * 2. Добавляет условие, где поле `salePlatform` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function salePlatformNot(mixed $value): self
    {
        return $this->ne('salePlatform', $value);
    }
    /**
     * Добавляет условие `salesChannels=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `salesChannels` в документации.
     * 2. Добавляет условие, где поле `salesChannels` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`.
     */
    public function salesChannels(mixed $value): self
    {
        return $this->eq('salesChannels', $value);
    }
}
