<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters\Generated;

use PkmStudio\MoySkladClient\Filters\AbstractEntityFilter;

/**
 * Фильтр сущности `invoiceIn` из документации Remap 1.2.
 */
final readonly class InvoiceInFilter extends AbstractEntityFilter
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
     * Добавляет условие `applicable=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `applicable` в документации.
     * 2. Добавляет условие, где поле `applicable` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function applicable(mixed $value): self
    {
        return $this->eq('applicable', $value);
    }
    /**
     * Добавляет условие `applicable!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `applicable` в документации.
     * 2. Добавляет условие, где поле `applicable` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function applicableNot(mixed $value): self
    {
        return $this->ne('applicable', $value);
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
     * Добавляет условие `contract=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `contract` в документации.
     * 2. Добавляет условие, где поле `contract` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function contract(mixed $value): self
    {
        return $this->eq('contract', $value);
    }
    /**
     * Добавляет условие `contract!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `contract` в документации.
     * 2. Добавляет условие, где поле `contract` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function contractNot(mixed $value): self
    {
        return $this->ne('contract', $value);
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
     * Добавляет условие `deleted=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `deleted` в документации.
     * 2. Добавляет условие, где поле `deleted` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function deleted(mixed $value): self
    {
        return $this->eq('deleted', $value);
    }
    /**
     * Добавляет условие `deleted!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `deleted` в документации.
     * 2. Добавляет условие, где поле `deleted` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function deletedNot(mixed $value): self
    {
        return $this->ne('deleted', $value);
    }
    /**
     * Добавляет условие `deleted>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `deleted` в документации.
     * 2. Добавляет условие, где поле `deleted` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function deletedGreaterThan(mixed $value): self
    {
        return $this->gt('deleted', $value);
    }
    /**
     * Добавляет условие `deleted>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `deleted` в документации.
     * 2. Добавляет условие, где поле `deleted` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function deletedGreaterOrEqual(mixed $value): self
    {
        return $this->gte('deleted', $value);
    }
    /**
     * Добавляет условие `deleted<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `deleted` в документации.
     * 2. Добавляет условие, где поле `deleted` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function deletedLessThan(mixed $value): self
    {
        return $this->lt('deleted', $value);
    }
    /**
     * Добавляет условие `deleted<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `deleted` в документации.
     * 2. Добавляет условие, где поле `deleted` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function deletedLessOrEqual(mixed $value): self
    {
        return $this->lte('deleted', $value);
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
     * Добавляет условие `externalCode=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `externalCode` в документации.
     * 2. Добавляет условие, где поле `externalCode` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function externalCode(mixed $value): self
    {
        return $this->eq('externalCode', $value);
    }
    /**
     * Добавляет условие `externalCode!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `externalCode` в документации.
     * 2. Добавляет условие, где поле `externalCode` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function externalCodeNot(mixed $value): self
    {
        return $this->ne('externalCode', $value);
    }
    /**
     * Добавляет условие `externalCode~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `externalCode` в документации.
     * 2. Добавляет условие, где поле `externalCode` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function externalCodeContains(mixed $value): self
    {
        return $this->contains('externalCode', $value);
    }
    /**
     * Добавляет условие `externalCode~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `externalCode` в документации.
     * 2. Добавляет условие, где поле `externalCode` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function externalCodeStartsWith(mixed $value): self
    {
        return $this->startsWith('externalCode', $value);
    }
    /**
     * Добавляет условие `externalCode=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `externalCode` в документации.
     * 2. Добавляет условие, где поле `externalCode` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function externalCodeEndsWith(mixed $value): self
    {
        return $this->endsWith('externalCode', $value);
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
     * Добавляет условие `incomingDate=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `incomingDate` в документации.
     * 2. Добавляет условие, где поле `incomingDate` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function incomingDate(mixed $value): self
    {
        return $this->eq('incomingDate', $value);
    }
    /**
     * Добавляет условие `incomingDate!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `incomingDate` в документации.
     * 2. Добавляет условие, где поле `incomingDate` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function incomingDateNot(mixed $value): self
    {
        return $this->ne('incomingDate', $value);
    }
    /**
     * Добавляет условие `incomingDate>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `incomingDate` в документации.
     * 2. Добавляет условие, где поле `incomingDate` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function incomingDateGreaterThan(mixed $value): self
    {
        return $this->gt('incomingDate', $value);
    }
    /**
     * Добавляет условие `incomingDate>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `incomingDate` в документации.
     * 2. Добавляет условие, где поле `incomingDate` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function incomingDateGreaterOrEqual(mixed $value): self
    {
        return $this->gte('incomingDate', $value);
    }
    /**
     * Добавляет условие `incomingDate<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `incomingDate` в документации.
     * 2. Добавляет условие, где поле `incomingDate` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function incomingDateLessThan(mixed $value): self
    {
        return $this->lt('incomingDate', $value);
    }
    /**
     * Добавляет условие `incomingDate<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `incomingDate` в документации.
     * 2. Добавляет условие, где поле `incomingDate` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function incomingDateLessOrEqual(mixed $value): self
    {
        return $this->lte('incomingDate', $value);
    }
    /**
     * Добавляет условие `incomingNumber=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `incomingNumber` в документации.
     * 2. Добавляет условие, где поле `incomingNumber` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function incomingNumber(mixed $value): self
    {
        return $this->eq('incomingNumber', $value);
    }
    /**
     * Добавляет условие `incomingNumber!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `incomingNumber` в документации.
     * 2. Добавляет условие, где поле `incomingNumber` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function incomingNumberNot(mixed $value): self
    {
        return $this->ne('incomingNumber', $value);
    }
    /**
     * Добавляет условие `incomingNumber~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `incomingNumber` в документации.
     * 2. Добавляет условие, где поле `incomingNumber` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function incomingNumberContains(mixed $value): self
    {
        return $this->contains('incomingNumber', $value);
    }
    /**
     * Добавляет условие `incomingNumber~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `incomingNumber` в документации.
     * 2. Добавляет условие, где поле `incomingNumber` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function incomingNumberStartsWith(mixed $value): self
    {
        return $this->startsWith('incomingNumber', $value);
    }
    /**
     * Добавляет условие `incomingNumber=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `incomingNumber` в документации.
     * 2. Добавляет условие, где поле `incomingNumber` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function incomingNumberEndsWith(mixed $value): self
    {
        return $this->endsWith('incomingNumber', $value);
    }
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
    /**
     * Добавляет условие `organization=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `organization` в документации.
     * 2. Добавляет условие, где поле `organization` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function organization(mixed $value): self
    {
        return $this->eq('organization', $value);
    }
    /**
     * Добавляет условие `organization!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `organization` в документации.
     * 2. Добавляет условие, где поле `organization` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function organizationNot(mixed $value): self
    {
        return $this->ne('organization', $value);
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
    /**
     * Добавляет условие `paymentPlannedMoment=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `paymentPlannedMoment` в документации.
     * 2. Добавляет условие, где поле `paymentPlannedMoment` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function paymentPlannedMoment(mixed $value): self
    {
        return $this->eq('paymentPlannedMoment', $value);
    }
    /**
     * Добавляет условие `paymentPlannedMoment!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `paymentPlannedMoment` в документации.
     * 2. Добавляет условие, где поле `paymentPlannedMoment` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function paymentPlannedMomentNot(mixed $value): self
    {
        return $this->ne('paymentPlannedMoment', $value);
    }
    /**
     * Добавляет условие `paymentPlannedMoment>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `paymentPlannedMoment` в документации.
     * 2. Добавляет условие, где поле `paymentPlannedMoment` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function paymentPlannedMomentGreaterThan(mixed $value): self
    {
        return $this->gt('paymentPlannedMoment', $value);
    }
    /**
     * Добавляет условие `paymentPlannedMoment>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `paymentPlannedMoment` в документации.
     * 2. Добавляет условие, где поле `paymentPlannedMoment` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function paymentPlannedMomentGreaterOrEqual(mixed $value): self
    {
        return $this->gte('paymentPlannedMoment', $value);
    }
    /**
     * Добавляет условие `paymentPlannedMoment<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `paymentPlannedMoment` в документации.
     * 2. Добавляет условие, где поле `paymentPlannedMoment` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function paymentPlannedMomentLessThan(mixed $value): self
    {
        return $this->lt('paymentPlannedMoment', $value);
    }
    /**
     * Добавляет условие `paymentPlannedMoment<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `paymentPlannedMoment` в документации.
     * 2. Добавляет условие, где поле `paymentPlannedMoment` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function paymentPlannedMomentLessOrEqual(mixed $value): self
    {
        return $this->lte('paymentPlannedMoment', $value);
    }
    /**
     * Добавляет условие `printed=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `printed` в документации.
     * 2. Добавляет условие, где поле `printed` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function printed(mixed $value): self
    {
        return $this->eq('printed', $value);
    }
    /**
     * Добавляет условие `printed!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `printed` в документации.
     * 2. Добавляет условие, где поле `printed` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function printedNot(mixed $value): self
    {
        return $this->ne('printed', $value);
    }
    /**
     * Добавляет условие `project=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `project` в документации.
     * 2. Добавляет условие, где поле `project` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function project(mixed $value): self
    {
        return $this->eq('project', $value);
    }
    /**
     * Добавляет условие `project!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `project` в документации.
     * 2. Добавляет условие, где поле `project` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function projectNot(mixed $value): self
    {
        return $this->ne('project', $value);
    }
    /**
     * Добавляет условие `published=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `published` в документации.
     * 2. Добавляет условие, где поле `published` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function published(mixed $value): self
    {
        return $this->eq('published', $value);
    }
    /**
     * Добавляет условие `published!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `published` в документации.
     * 2. Добавляет условие, где поле `published` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function publishedNot(mixed $value): self
    {
        return $this->ne('published', $value);
    }
    /**
     * Добавляет условие `shared=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `shared` в документации.
     * 2. Добавляет условие, где поле `shared` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function shared(mixed $value): self
    {
        return $this->eq('shared', $value);
    }
    /**
     * Добавляет условие `shared!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `shared` в документации.
     * 2. Добавляет условие, где поле `shared` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function sharedNot(mixed $value): self
    {
        return $this->ne('shared', $value);
    }
    /**
     * Добавляет условие `state=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `state` в документации.
     * 2. Добавляет условие, где поле `state` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function state(mixed $value): self
    {
        return $this->eq('state', $value);
    }
    /**
     * Добавляет условие `state!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `state` в документации.
     * 2. Добавляет условие, где поле `state` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function stateNot(mixed $value): self
    {
        return $this->ne('state', $value);
    }
    /**
     * Добавляет условие `store=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `store` в документации.
     * 2. Добавляет условие, где поле `store` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function store(mixed $value): self
    {
        return $this->eq('store', $value);
    }
    /**
     * Добавляет условие `store!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `store` в документации.
     * 2. Добавляет условие, где поле `store` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function storeNot(mixed $value): self
    {
        return $this->ne('store', $value);
    }
    /**
     * Добавляет условие `sum=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `sum` в документации.
     * 2. Добавляет условие, где поле `sum` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function sum(mixed $value): self
    {
        return $this->eq('sum', $value);
    }
    /**
     * Добавляет условие `sum!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `sum` в документации.
     * 2. Добавляет условие, где поле `sum` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function sumNot(mixed $value): self
    {
        return $this->ne('sum', $value);
    }
    /**
     * Добавляет условие `sum>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `sum` в документации.
     * 2. Добавляет условие, где поле `sum` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function sumGreaterThan(mixed $value): self
    {
        return $this->gt('sum', $value);
    }
    /**
     * Добавляет условие `sum>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `sum` в документации.
     * 2. Добавляет условие, где поле `sum` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function sumGreaterOrEqual(mixed $value): self
    {
        return $this->gte('sum', $value);
    }
    /**
     * Добавляет условие `sum<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `sum` в документации.
     * 2. Добавляет условие, где поле `sum` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function sumLessThan(mixed $value): self
    {
        return $this->lt('sum', $value);
    }
    /**
     * Добавляет условие `sum<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `sum` в документации.
     * 2. Добавляет условие, где поле `sum` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function sumLessOrEqual(mixed $value): self
    {
        return $this->lte('sum', $value);
    }
    /**
     * Добавляет условие `syncId=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `syncId` в документации.
     * 2. Добавляет условие, где поле `syncId` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function syncId(mixed $value): self
    {
        return $this->eq('syncId', $value);
    }
    /**
     * Добавляет условие `syncId!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `syncId` в документации.
     * 2. Добавляет условие, где поле `syncId` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function syncIdNot(mixed $value): self
    {
        return $this->ne('syncId', $value);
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
