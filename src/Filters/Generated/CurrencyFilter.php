<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters\Generated;

use PkmStudio\MoySkladClient\Filters\AbstractEntityFilter;

/**
 * Фильтр сущности `currency` из документации Remap 1.2.
 */
final readonly class CurrencyFilter extends AbstractEntityFilter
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
     * Добавляет условие `code=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `code` в документации.
     * 2. Добавляет условие, где поле `code` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function code(mixed $value): self
    {
        return $this->eq('code', $value);
    }
    /**
     * Добавляет условие `code!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `code` в документации.
     * 2. Добавляет условие, где поле `code` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function codeNot(mixed $value): self
    {
        return $this->ne('code', $value);
    }
    /**
     * Добавляет условие `code~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `code` в документации.
     * 2. Добавляет условие, где поле `code` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function codeContains(mixed $value): self
    {
        return $this->contains('code', $value);
    }
    /**
     * Добавляет условие `code~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `code` в документации.
     * 2. Добавляет условие, где поле `code` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function codeStartsWith(mixed $value): self
    {
        return $this->startsWith('code', $value);
    }
    /**
     * Добавляет условие `code=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `code` в документации.
     * 2. Добавляет условие, где поле `code` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function codeEndsWith(mixed $value): self
    {
        return $this->endsWith('code', $value);
    }
    /**
     * Добавляет условие `default=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `default` в документации.
     * 2. Добавляет условие, где поле `default` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function default(mixed $value): self
    {
        return $this->eq('default', $value);
    }
    /**
     * Добавляет условие `default!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `default` в документации.
     * 2. Добавляет условие, где поле `default` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function defaultNot(mixed $value): self
    {
        return $this->ne('default', $value);
    }
    /**
     * Добавляет условие `fullName=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `fullName` в документации.
     * 2. Добавляет условие, где поле `fullName` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function fullName(mixed $value): self
    {
        return $this->eq('fullName', $value);
    }
    /**
     * Добавляет условие `fullName!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `fullName` в документации.
     * 2. Добавляет условие, где поле `fullName` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function fullNameNot(mixed $value): self
    {
        return $this->ne('fullName', $value);
    }
    /**
     * Добавляет условие `fullName~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `fullName` в документации.
     * 2. Добавляет условие, где поле `fullName` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function fullNameContains(mixed $value): self
    {
        return $this->contains('fullName', $value);
    }
    /**
     * Добавляет условие `fullName~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `fullName` в документации.
     * 2. Добавляет условие, где поле `fullName` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function fullNameStartsWith(mixed $value): self
    {
        return $this->startsWith('fullName', $value);
    }
    /**
     * Добавляет условие `fullName=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `fullName` в документации.
     * 2. Добавляет условие, где поле `fullName` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function fullNameEndsWith(mixed $value): self
    {
        return $this->endsWith('fullName', $value);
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
     * Добавляет условие `isoCode=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `isoCode` в документации.
     * 2. Добавляет условие, где поле `isoCode` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function isoCode(mixed $value): self
    {
        return $this->eq('isoCode', $value);
    }
    /**
     * Добавляет условие `isoCode!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `isoCode` в документации.
     * 2. Добавляет условие, где поле `isoCode` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function isoCodeNot(mixed $value): self
    {
        return $this->ne('isoCode', $value);
    }
    /**
     * Добавляет условие `isoCode~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `isoCode` в документации.
     * 2. Добавляет условие, где поле `isoCode` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function isoCodeContains(mixed $value): self
    {
        return $this->contains('isoCode', $value);
    }
    /**
     * Добавляет условие `isoCode~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `isoCode` в документации.
     * 2. Добавляет условие, где поле `isoCode` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function isoCodeStartsWith(mixed $value): self
    {
        return $this->startsWith('isoCode', $value);
    }
    /**
     * Добавляет условие `isoCode=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `isoCode` в документации.
     * 2. Добавляет условие, где поле `isoCode` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function isoCodeEndsWith(mixed $value): self
    {
        return $this->endsWith('isoCode', $value);
    }
    /**
     * Добавляет условие `multiplicity=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `multiplicity` в документации.
     * 2. Добавляет условие, где поле `multiplicity` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function multiplicity(mixed $value): self
    {
        return $this->eq('multiplicity', $value);
    }
    /**
     * Добавляет условие `multiplicity!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `multiplicity` в документации.
     * 2. Добавляет условие, где поле `multiplicity` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function multiplicityNot(mixed $value): self
    {
        return $this->ne('multiplicity', $value);
    }
    /**
     * Добавляет условие `multiplicity>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `multiplicity` в документации.
     * 2. Добавляет условие, где поле `multiplicity` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function multiplicityGreaterThan(mixed $value): self
    {
        return $this->gt('multiplicity', $value);
    }
    /**
     * Добавляет условие `multiplicity>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `multiplicity` в документации.
     * 2. Добавляет условие, где поле `multiplicity` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function multiplicityGreaterOrEqual(mixed $value): self
    {
        return $this->gte('multiplicity', $value);
    }
    /**
     * Добавляет условие `multiplicity<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `multiplicity` в документации.
     * 2. Добавляет условие, где поле `multiplicity` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function multiplicityLessThan(mixed $value): self
    {
        return $this->lt('multiplicity', $value);
    }
    /**
     * Добавляет условие `multiplicity<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `multiplicity` в документации.
     * 2. Добавляет условие, где поле `multiplicity` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function multiplicityLessOrEqual(mixed $value): self
    {
        return $this->lte('multiplicity', $value);
    }
    /**
     * Добавляет условие `name=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `name` в документации.
     * 2. Добавляет условие, где поле `name` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function name(mixed $value): self
    {
        return $this->eq('name', $value);
    }
    /**
     * Добавляет условие `name!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `name` в документации.
     * 2. Добавляет условие, где поле `name` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function nameNot(mixed $value): self
    {
        return $this->ne('name', $value);
    }
    /**
     * Добавляет условие `name~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `name` в документации.
     * 2. Добавляет условие, где поле `name` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function nameContains(mixed $value): self
    {
        return $this->contains('name', $value);
    }
    /**
     * Добавляет условие `name~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `name` в документации.
     * 2. Добавляет условие, где поле `name` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function nameStartsWith(mixed $value): self
    {
        return $this->startsWith('name', $value);
    }
    /**
     * Добавляет условие `name=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `name` в документации.
     * 2. Добавляет условие, где поле `name` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function nameEndsWith(mixed $value): self
    {
        return $this->endsWith('name', $value);
    }
}
