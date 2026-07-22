<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters\Generated;

use PkmStudio\MoySkladClient\Filters\AbstractEntityFilter;

/**
 * Фильтр сущности `task` из документации Remap 1.2.
 */
final readonly class TaskFilter extends AbstractEntityFilter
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
     * Добавляет условие `agent=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `agent` в документации.
     * 2. Добавляет условие, где поле `agent` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function agent(mixed $value): self
    {
        return $this->eq('agent', $value);
    }
    /**
     * Добавляет условие `agent!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `agent` в документации.
     * 2. Добавляет условие, где поле `agent` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function agentNot(mixed $value): self
    {
        return $this->ne('agent', $value);
    }
    /**
     * Добавляет условие `assignee=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `assignee` в документации.
     * 2. Добавляет условие, где поле `assignee` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function assignee(mixed $value): self
    {
        return $this->eq('assignee', $value);
    }
    /**
     * Добавляет условие `assignee!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `assignee` в документации.
     * 2. Добавляет условие, где поле `assignee` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function assigneeNot(mixed $value): self
    {
        return $this->ne('assignee', $value);
    }
    /**
     * Добавляет условие `author=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `author` в документации.
     * 2. Добавляет условие, где поле `author` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function author(mixed $value): self
    {
        return $this->eq('author', $value);
    }
    /**
     * Добавляет условие `author!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `author` в документации.
     * 2. Добавляет условие, где поле `author` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function authorNot(mixed $value): self
    {
        return $this->ne('author', $value);
    }
    /**
     * Добавляет условие `created=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `created` в документации.
     * 2. Добавляет условие, где поле `created` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function created(mixed $value): self
    {
        return $this->eq('created', $value);
    }
    /**
     * Добавляет условие `created!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `created` в документации.
     * 2. Добавляет условие, где поле `created` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function createdNot(mixed $value): self
    {
        return $this->ne('created', $value);
    }
    /**
     * Добавляет условие `created>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `created` в документации.
     * 2. Добавляет условие, где поле `created` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function createdGreaterThan(mixed $value): self
    {
        return $this->gt('created', $value);
    }
    /**
     * Добавляет условие `created>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `created` в документации.
     * 2. Добавляет условие, где поле `created` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function createdGreaterOrEqual(mixed $value): self
    {
        return $this->gte('created', $value);
    }
    /**
     * Добавляет условие `created<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `created` в документации.
     * 2. Добавляет условие, где поле `created` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function createdLessThan(mixed $value): self
    {
        return $this->lt('created', $value);
    }
    /**
     * Добавляет условие `created<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `created` в документации.
     * 2. Добавляет условие, где поле `created` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function createdLessOrEqual(mixed $value): self
    {
        return $this->lte('created', $value);
    }
    /**
     * Добавляет условие `description=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `description` в документации.
     * 2. Добавляет условие, где поле `description` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function description(mixed $value): self
    {
        return $this->eq('description', $value);
    }
    /**
     * Добавляет условие `description!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `description` в документации.
     * 2. Добавляет условие, где поле `description` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function descriptionNot(mixed $value): self
    {
        return $this->ne('description', $value);
    }
    /**
     * Добавляет условие `description~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `description` в документации.
     * 2. Добавляет условие, где поле `description` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function descriptionContains(mixed $value): self
    {
        return $this->contains('description', $value);
    }
    /**
     * Добавляет условие `description~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `description` в документации.
     * 2. Добавляет условие, где поле `description` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function descriptionStartsWith(mixed $value): self
    {
        return $this->startsWith('description', $value);
    }
    /**
     * Добавляет условие `description=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `description` в документации.
     * 2. Добавляет условие, где поле `description` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function descriptionEndsWith(mixed $value): self
    {
        return $this->endsWith('description', $value);
    }
    /**
     * Добавляет условие `done=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `done` в документации.
     * 2. Добавляет условие, где поле `done` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function done(mixed $value): self
    {
        return $this->eq('done', $value);
    }
    /**
     * Добавляет условие `done!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `done` в документации.
     * 2. Добавляет условие, где поле `done` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function doneNot(mixed $value): self
    {
        return $this->ne('done', $value);
    }
    /**
     * Добавляет условие `dueToDate=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `dueToDate` в документации.
     * 2. Добавляет условие, где поле `dueToDate` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function dueToDate(mixed $value): self
    {
        return $this->eq('dueToDate', $value);
    }
    /**
     * Добавляет условие `dueToDate!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `dueToDate` в документации.
     * 2. Добавляет условие, где поле `dueToDate` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function dueToDateNot(mixed $value): self
    {
        return $this->ne('dueToDate', $value);
    }
    /**
     * Добавляет условие `dueToDate>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `dueToDate` в документации.
     * 2. Добавляет условие, где поле `dueToDate` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function dueToDateGreaterThan(mixed $value): self
    {
        return $this->gt('dueToDate', $value);
    }
    /**
     * Добавляет условие `dueToDate>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `dueToDate` в документации.
     * 2. Добавляет условие, где поле `dueToDate` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function dueToDateGreaterOrEqual(mixed $value): self
    {
        return $this->gte('dueToDate', $value);
    }
    /**
     * Добавляет условие `dueToDate<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `dueToDate` в документации.
     * 2. Добавляет условие, где поле `dueToDate` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function dueToDateLessThan(mixed $value): self
    {
        return $this->lt('dueToDate', $value);
    }
    /**
     * Добавляет условие `dueToDate<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `dueToDate` в документации.
     * 2. Добавляет условие, где поле `dueToDate` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function dueToDateLessOrEqual(mixed $value): self
    {
        return $this->lte('dueToDate', $value);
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
     * Добавляет условие `operation=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `operation` в документации.
     * 2. Добавляет условие, где поле `operation` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function operation(mixed $value): self
    {
        return $this->eq('operation', $value);
    }
    /**
     * Добавляет условие `operation!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `operation` в документации.
     * 2. Добавляет условие, где поле `operation` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function operationNot(mixed $value): self
    {
        return $this->ne('operation', $value);
    }
    /**
     * Добавляет условие `updated=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `updated` в документации.
     * 2. Добавляет условие, где поле `updated` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function updated(mixed $value): self
    {
        return $this->eq('updated', $value);
    }
    /**
     * Добавляет условие `updated!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `updated` в документации.
     * 2. Добавляет условие, где поле `updated` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function updatedNot(mixed $value): self
    {
        return $this->ne('updated', $value);
    }
    /**
     * Добавляет условие `updated>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `updated` в документации.
     * 2. Добавляет условие, где поле `updated` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function updatedGreaterThan(mixed $value): self
    {
        return $this->gt('updated', $value);
    }
    /**
     * Добавляет условие `updated>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `updated` в документации.
     * 2. Добавляет условие, где поле `updated` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function updatedGreaterOrEqual(mixed $value): self
    {
        return $this->gte('updated', $value);
    }
    /**
     * Добавляет условие `updated<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `updated` в документации.
     * 2. Добавляет условие, где поле `updated` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function updatedLessThan(mixed $value): self
    {
        return $this->lt('updated', $value);
    }
    /**
     * Добавляет условие `updated<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `updated` в документации.
     * 2. Добавляет условие, где поле `updated` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function updatedLessOrEqual(mixed $value): self
    {
        return $this->lte('updated', $value);
    }
}
