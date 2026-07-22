<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters\Generated;

use PkmStudio\MoySkladClient\Filters\AbstractEntityFilter;

/**
 * Фильтр сущности `counterparty` из документации Remap 1.2.
 */
final readonly class CounterpartyFilter extends AbstractEntityFilter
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
     * Добавляет условие `actualAddress=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `actualAddress` в документации.
     * 2. Добавляет условие, где поле `actualAddress` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function actualAddress(mixed $value): self
    {
        return $this->eq('actualAddress', $value);
    }
    /**
     * Добавляет условие `actualAddress!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `actualAddress` в документации.
     * 2. Добавляет условие, где поле `actualAddress` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function actualAddressNot(mixed $value): self
    {
        return $this->ne('actualAddress', $value);
    }
    /**
     * Добавляет условие `actualAddress~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `actualAddress` в документации.
     * 2. Добавляет условие, где поле `actualAddress` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function actualAddressContains(mixed $value): self
    {
        return $this->contains('actualAddress', $value);
    }
    /**
     * Добавляет условие `actualAddress~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `actualAddress` в документации.
     * 2. Добавляет условие, где поле `actualAddress` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function actualAddressStartsWith(mixed $value): self
    {
        return $this->startsWith('actualAddress', $value);
    }
    /**
     * Добавляет условие `actualAddress=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `actualAddress` в документации.
     * 2. Добавляет условие, где поле `actualAddress` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function actualAddressEndsWith(mixed $value): self
    {
        return $this->endsWith('actualAddress', $value);
    }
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
     * Добавляет условие `bin=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `bin` в документации.
     * 2. Добавляет условие, где поле `bin` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function bin(mixed $value): self
    {
        return $this->eq('bin', $value);
    }
    /**
     * Добавляет условие `bin!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `bin` в документации.
     * 2. Добавляет условие, где поле `bin` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function binNot(mixed $value): self
    {
        return $this->ne('bin', $value);
    }
    /**
     * Добавляет условие `bin~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `bin` в документации.
     * 2. Добавляет условие, где поле `bin` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function binContains(mixed $value): self
    {
        return $this->contains('bin', $value);
    }
    /**
     * Добавляет условие `bin~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `bin` в документации.
     * 2. Добавляет условие, где поле `bin` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function binStartsWith(mixed $value): self
    {
        return $this->startsWith('bin', $value);
    }
    /**
     * Добавляет условие `bin=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `bin` в документации.
     * 2. Добавляет условие, где поле `bin` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function binEndsWith(mixed $value): self
    {
        return $this->endsWith('bin', $value);
    }
    /**
     * Добавляет условие `certificateDate=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `certificateDate` в документации.
     * 2. Добавляет условие, где поле `certificateDate` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function certificateDate(mixed $value): self
    {
        return $this->eq('certificateDate', $value);
    }
    /**
     * Добавляет условие `certificateDate!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `certificateDate` в документации.
     * 2. Добавляет условие, где поле `certificateDate` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function certificateDateNot(mixed $value): self
    {
        return $this->ne('certificateDate', $value);
    }
    /**
     * Добавляет условие `certificateDate~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `certificateDate` в документации.
     * 2. Добавляет условие, где поле `certificateDate` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function certificateDateContains(mixed $value): self
    {
        return $this->contains('certificateDate', $value);
    }
    /**
     * Добавляет условие `certificateDate~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `certificateDate` в документации.
     * 2. Добавляет условие, где поле `certificateDate` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function certificateDateStartsWith(mixed $value): self
    {
        return $this->startsWith('certificateDate', $value);
    }
    /**
     * Добавляет условие `certificateDate=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `certificateDate` в документации.
     * 2. Добавляет условие, где поле `certificateDate` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function certificateDateEndsWith(mixed $value): self
    {
        return $this->endsWith('certificateDate', $value);
    }
    /**
     * Добавляет условие `certificateNumber=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `certificateNumber` в документации.
     * 2. Добавляет условие, где поле `certificateNumber` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function certificateNumber(mixed $value): self
    {
        return $this->eq('certificateNumber', $value);
    }
    /**
     * Добавляет условие `certificateNumber!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `certificateNumber` в документации.
     * 2. Добавляет условие, где поле `certificateNumber` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function certificateNumberNot(mixed $value): self
    {
        return $this->ne('certificateNumber', $value);
    }
    /**
     * Добавляет условие `certificateNumber~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `certificateNumber` в документации.
     * 2. Добавляет условие, где поле `certificateNumber` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function certificateNumberContains(mixed $value): self
    {
        return $this->contains('certificateNumber', $value);
    }
    /**
     * Добавляет условие `certificateNumber~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `certificateNumber` в документации.
     * 2. Добавляет условие, где поле `certificateNumber` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function certificateNumberStartsWith(mixed $value): self
    {
        return $this->startsWith('certificateNumber', $value);
    }
    /**
     * Добавляет условие `certificateNumber=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `certificateNumber` в документации.
     * 2. Добавляет условие, где поле `certificateNumber` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function certificateNumberEndsWith(mixed $value): self
    {
        return $this->endsWith('certificateNumber', $value);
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
     * Добавляет условие `companyType=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `companyType` в документации.
     * 2. Добавляет условие, где поле `companyType` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function companyType(mixed $value): self
    {
        return $this->eq('companyType', $value);
    }
    /**
     * Добавляет условие `companyType!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `companyType` в документации.
     * 2. Добавляет условие, где поле `companyType` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function companyTypeNot(mixed $value): self
    {
        return $this->ne('companyType', $value);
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
     * Добавляет условие `discountCardNumber=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `discountCardNumber` в документации.
     * 2. Добавляет условие, где поле `discountCardNumber` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function discountCardNumber(mixed $value): self
    {
        return $this->eq('discountCardNumber', $value);
    }
    /**
     * Добавляет условие `discountCardNumber!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `discountCardNumber` в документации.
     * 2. Добавляет условие, где поле `discountCardNumber` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function discountCardNumberNot(mixed $value): self
    {
        return $this->ne('discountCardNumber', $value);
    }
    /**
     * Добавляет условие `discountCardNumber~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `discountCardNumber` в документации.
     * 2. Добавляет условие, где поле `discountCardNumber` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function discountCardNumberContains(mixed $value): self
    {
        return $this->contains('discountCardNumber', $value);
    }
    /**
     * Добавляет условие `discountCardNumber~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `discountCardNumber` в документации.
     * 2. Добавляет условие, где поле `discountCardNumber` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function discountCardNumberStartsWith(mixed $value): self
    {
        return $this->startsWith('discountCardNumber', $value);
    }
    /**
     * Добавляет условие `discountCardNumber=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `discountCardNumber` в документации.
     * 2. Добавляет условие, где поле `discountCardNumber` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function discountCardNumberEndsWith(mixed $value): self
    {
        return $this->endsWith('discountCardNumber', $value);
    }
    /**
     * Добавляет условие `email=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `email` в документации.
     * 2. Добавляет условие, где поле `email` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function email(mixed $value): self
    {
        return $this->eq('email', $value);
    }
    /**
     * Добавляет условие `email!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `email` в документации.
     * 2. Добавляет условие, где поле `email` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function emailNot(mixed $value): self
    {
        return $this->ne('email', $value);
    }
    /**
     * Добавляет условие `email~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `email` в документации.
     * 2. Добавляет условие, где поле `email` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function emailContains(mixed $value): self
    {
        return $this->contains('email', $value);
    }
    /**
     * Добавляет условие `email~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `email` в документации.
     * 2. Добавляет условие, где поле `email` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function emailStartsWith(mixed $value): self
    {
        return $this->startsWith('email', $value);
    }
    /**
     * Добавляет условие `email=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `email` в документации.
     * 2. Добавляет условие, где поле `email` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function emailEndsWith(mixed $value): self
    {
        return $this->endsWith('email', $value);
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
     * Добавляет условие `fax=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `fax` в документации.
     * 2. Добавляет условие, где поле `fax` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function fax(mixed $value): self
    {
        return $this->eq('fax', $value);
    }
    /**
     * Добавляет условие `fax!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `fax` в документации.
     * 2. Добавляет условие, где поле `fax` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function faxNot(mixed $value): self
    {
        return $this->ne('fax', $value);
    }
    /**
     * Добавляет условие `fax~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `fax` в документации.
     * 2. Добавляет условие, где поле `fax` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function faxContains(mixed $value): self
    {
        return $this->contains('fax', $value);
    }
    /**
     * Добавляет условие `fax~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `fax` в документации.
     * 2. Добавляет условие, где поле `fax` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function faxStartsWith(mixed $value): self
    {
        return $this->startsWith('fax', $value);
    }
    /**
     * Добавляет условие `fax=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `fax` в документации.
     * 2. Добавляет условие, где поле `fax` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function faxEndsWith(mixed $value): self
    {
        return $this->endsWith('fax', $value);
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
     * Добавляет условие `iin=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `iin` в документации.
     * 2. Добавляет условие, где поле `iin` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function iin(mixed $value): self
    {
        return $this->eq('iin', $value);
    }
    /**
     * Добавляет условие `iin!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `iin` в документации.
     * 2. Добавляет условие, где поле `iin` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function iinNot(mixed $value): self
    {
        return $this->ne('iin', $value);
    }
    /**
     * Добавляет условие `iin~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `iin` в документации.
     * 2. Добавляет условие, где поле `iin` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function iinContains(mixed $value): self
    {
        return $this->contains('iin', $value);
    }
    /**
     * Добавляет условие `iin~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `iin` в документации.
     * 2. Добавляет условие, где поле `iin` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function iinStartsWith(mixed $value): self
    {
        return $this->startsWith('iin', $value);
    }
    /**
     * Добавляет условие `iin=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `iin` в документации.
     * 2. Добавляет условие, где поле `iin` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function iinEndsWith(mixed $value): self
    {
        return $this->endsWith('iin', $value);
    }
    /**
     * Добавляет условие `inn=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `inn` в документации.
     * 2. Добавляет условие, где поле `inn` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function inn(mixed $value): self
    {
        return $this->eq('inn', $value);
    }
    /**
     * Добавляет условие `inn!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `inn` в документации.
     * 2. Добавляет условие, где поле `inn` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function innNot(mixed $value): self
    {
        return $this->ne('inn', $value);
    }
    /**
     * Добавляет условие `inn~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `inn` в документации.
     * 2. Добавляет условие, где поле `inn` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function innContains(mixed $value): self
    {
        return $this->contains('inn', $value);
    }
    /**
     * Добавляет условие `inn~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `inn` в документации.
     * 2. Добавляет условие, где поле `inn` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function innStartsWith(mixed $value): self
    {
        return $this->startsWith('inn', $value);
    }
    /**
     * Добавляет условие `inn=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `inn` в документации.
     * 2. Добавляет условие, где поле `inn` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function innEndsWith(mixed $value): self
    {
        return $this->endsWith('inn', $value);
    }
    /**
     * Добавляет условие `kbe=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `kbe` в документации.
     * 2. Добавляет условие, где поле `kbe` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function kbe(mixed $value): self
    {
        return $this->eq('kbe', $value);
    }
    /**
     * Добавляет условие `kbe!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `kbe` в документации.
     * 2. Добавляет условие, где поле `kbe` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function kbeNot(mixed $value): self
    {
        return $this->ne('kbe', $value);
    }
    /**
     * Добавляет условие `kbe~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `kbe` в документации.
     * 2. Добавляет условие, где поле `kbe` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function kbeContains(mixed $value): self
    {
        return $this->contains('kbe', $value);
    }
    /**
     * Добавляет условие `kbe~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `kbe` в документации.
     * 2. Добавляет условие, где поле `kbe` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function kbeStartsWith(mixed $value): self
    {
        return $this->startsWith('kbe', $value);
    }
    /**
     * Добавляет условие `kbe=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `kbe` в документации.
     * 2. Добавляет условие, где поле `kbe` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function kbeEndsWith(mixed $value): self
    {
        return $this->endsWith('kbe', $value);
    }
    /**
     * Добавляет условие `kpp=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `kpp` в документации.
     * 2. Добавляет условие, где поле `kpp` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function kpp(mixed $value): self
    {
        return $this->eq('kpp', $value);
    }
    /**
     * Добавляет условие `kpp!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `kpp` в документации.
     * 2. Добавляет условие, где поле `kpp` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function kppNot(mixed $value): self
    {
        return $this->ne('kpp', $value);
    }
    /**
     * Добавляет условие `kpp~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `kpp` в документации.
     * 2. Добавляет условие, где поле `kpp` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function kppContains(mixed $value): self
    {
        return $this->contains('kpp', $value);
    }
    /**
     * Добавляет условие `kpp~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `kpp` в документации.
     * 2. Добавляет условие, где поле `kpp` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function kppStartsWith(mixed $value): self
    {
        return $this->startsWith('kpp', $value);
    }
    /**
     * Добавляет условие `kpp=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `kpp` в документации.
     * 2. Добавляет условие, где поле `kpp` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function kppEndsWith(mixed $value): self
    {
        return $this->endsWith('kpp', $value);
    }
    /**
     * Добавляет условие `legalAddress=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `legalAddress` в документации.
     * 2. Добавляет условие, где поле `legalAddress` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function legalAddress(mixed $value): self
    {
        return $this->eq('legalAddress', $value);
    }
    /**
     * Добавляет условие `legalAddress!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `legalAddress` в документации.
     * 2. Добавляет условие, где поле `legalAddress` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function legalAddressNot(mixed $value): self
    {
        return $this->ne('legalAddress', $value);
    }
    /**
     * Добавляет условие `legalAddress~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `legalAddress` в документации.
     * 2. Добавляет условие, где поле `legalAddress` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function legalAddressContains(mixed $value): self
    {
        return $this->contains('legalAddress', $value);
    }
    /**
     * Добавляет условие `legalAddress~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `legalAddress` в документации.
     * 2. Добавляет условие, где поле `legalAddress` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function legalAddressStartsWith(mixed $value): self
    {
        return $this->startsWith('legalAddress', $value);
    }
    /**
     * Добавляет условие `legalAddress=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `legalAddress` в документации.
     * 2. Добавляет условие, где поле `legalAddress` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function legalAddressEndsWith(mixed $value): self
    {
        return $this->endsWith('legalAddress', $value);
    }
    /**
     * Добавляет условие `legalTitle=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `legalTitle` в документации.
     * 2. Добавляет условие, где поле `legalTitle` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function legalTitle(mixed $value): self
    {
        return $this->eq('legalTitle', $value);
    }
    /**
     * Добавляет условие `legalTitle!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `legalTitle` в документации.
     * 2. Добавляет условие, где поле `legalTitle` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function legalTitleNot(mixed $value): self
    {
        return $this->ne('legalTitle', $value);
    }
    /**
     * Добавляет условие `legalTitle~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `legalTitle` в документации.
     * 2. Добавляет условие, где поле `legalTitle` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function legalTitleContains(mixed $value): self
    {
        return $this->contains('legalTitle', $value);
    }
    /**
     * Добавляет условие `legalTitle~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `legalTitle` в документации.
     * 2. Добавляет условие, где поле `legalTitle` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function legalTitleStartsWith(mixed $value): self
    {
        return $this->startsWith('legalTitle', $value);
    }
    /**
     * Добавляет условие `legalTitle=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `legalTitle` в документации.
     * 2. Добавляет условие, где поле `legalTitle` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function legalTitleEndsWith(mixed $value): self
    {
        return $this->endsWith('legalTitle', $value);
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
     * Добавляет условие `oked=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `oked` в документации.
     * 2. Добавляет условие, где поле `oked` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function oked(mixed $value): self
    {
        return $this->eq('oked', $value);
    }
    /**
     * Добавляет условие `oked!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `oked` в документации.
     * 2. Добавляет условие, где поле `oked` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function okedNot(mixed $value): self
    {
        return $this->ne('oked', $value);
    }
    /**
     * Добавляет условие `oked~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `oked` в документации.
     * 2. Добавляет условие, где поле `oked` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function okedContains(mixed $value): self
    {
        return $this->contains('oked', $value);
    }
    /**
     * Добавляет условие `oked~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `oked` в документации.
     * 2. Добавляет условие, где поле `oked` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function okedStartsWith(mixed $value): self
    {
        return $this->startsWith('oked', $value);
    }
    /**
     * Добавляет условие `oked=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `oked` в документации.
     * 2. Добавляет условие, где поле `oked` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function okedEndsWith(mixed $value): self
    {
        return $this->endsWith('oked', $value);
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
     * Добавляет условие `phone=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `phone` в документации.
     * 2. Добавляет условие, где поле `phone` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function phone(mixed $value): self
    {
        return $this->eq('phone', $value);
    }
    /**
     * Добавляет условие `phone!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `phone` в документации.
     * 2. Добавляет условие, где поле `phone` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function phoneNot(mixed $value): self
    {
        return $this->ne('phone', $value);
    }
    /**
     * Добавляет условие `phone~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `phone` в документации.
     * 2. Добавляет условие, где поле `phone` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function phoneContains(mixed $value): self
    {
        return $this->contains('phone', $value);
    }
    /**
     * Добавляет условие `phone~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `phone` в документации.
     * 2. Добавляет условие, где поле `phone` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function phoneStartsWith(mixed $value): self
    {
        return $this->startsWith('phone', $value);
    }
    /**
     * Добавляет условие `phone=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `phone` в документации.
     * 2. Добавляет условие, где поле `phone` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function phoneEndsWith(mixed $value): self
    {
        return $this->endsWith('phone', $value);
    }
    /**
     * Добавляет условие `pinfl=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `pinfl` в документации.
     * 2. Добавляет условие, где поле `pinfl` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function pinfl(mixed $value): self
    {
        return $this->eq('pinfl', $value);
    }
    /**
     * Добавляет условие `pinfl!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `pinfl` в документации.
     * 2. Добавляет условие, где поле `pinfl` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function pinflNot(mixed $value): self
    {
        return $this->ne('pinfl', $value);
    }
    /**
     * Добавляет условие `pinfl~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `pinfl` в документации.
     * 2. Добавляет условие, где поле `pinfl` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function pinflContains(mixed $value): self
    {
        return $this->contains('pinfl', $value);
    }
    /**
     * Добавляет условие `pinfl~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `pinfl` в документации.
     * 2. Добавляет условие, где поле `pinfl` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function pinflStartsWith(mixed $value): self
    {
        return $this->startsWith('pinfl', $value);
    }
    /**
     * Добавляет условие `pinfl=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `pinfl` в документации.
     * 2. Добавляет условие, где поле `pinfl` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function pinflEndsWith(mixed $value): self
    {
        return $this->endsWith('pinfl', $value);
    }
    /**
     * Добавляет условие `priceType=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `priceType` в документации.
     * 2. Добавляет условие, где поле `priceType` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function priceType(mixed $value): self
    {
        return $this->eq('priceType', $value);
    }
    /**
     * Добавляет условие `priceType!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `priceType` в документации.
     * 2. Добавляет условие, где поле `priceType` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function priceTypeNot(mixed $value): self
    {
        return $this->ne('priceType', $value);
    }
    /**
     * Добавляет условие `priceType~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `priceType` в документации.
     * 2. Добавляет условие, где поле `priceType` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function priceTypeContains(mixed $value): self
    {
        return $this->contains('priceType', $value);
    }
    /**
     * Добавляет условие `priceType~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `priceType` в документации.
     * 2. Добавляет условие, где поле `priceType` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function priceTypeStartsWith(mixed $value): self
    {
        return $this->startsWith('priceType', $value);
    }
    /**
     * Добавляет условие `priceType=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `priceType` в документации.
     * 2. Добавляет условие, где поле `priceType` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function priceTypeEndsWith(mixed $value): self
    {
        return $this->endsWith('priceType', $value);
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
     * Добавляет условие `tags=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `tags` в документации.
     * 2. Добавляет условие, где поле `tags` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function tags(mixed $value): self
    {
        return $this->eq('tags', $value);
    }
    /**
     * Добавляет условие `tags!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `tags` в документации.
     * 2. Добавляет условие, где поле `tags` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function tagsNot(mixed $value): self
    {
        return $this->ne('tags', $value);
    }
    /**
     * Добавляет условие `tags~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `tags` в документации.
     * 2. Добавляет условие, где поле `tags` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function tagsContains(mixed $value): self
    {
        return $this->contains('tags', $value);
    }
    /**
     * Добавляет условие `tags~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `tags` в документации.
     * 2. Добавляет условие, где поле `tags` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function tagsStartsWith(mixed $value): self
    {
        return $this->startsWith('tags', $value);
    }
    /**
     * Добавляет условие `tags=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `tags` в документации.
     * 2. Добавляет условие, где поле `tags` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function tagsEndsWith(mixed $value): self
    {
        return $this->endsWith('tags', $value);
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
    /**
     * Добавляет условие `vatCertificateDate=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `vatCertificateDate` в документации.
     * 2. Добавляет условие, где поле `vatCertificateDate` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatCertificateDate(mixed $value): self
    {
        return $this->eq('vatCertificateDate', $value);
    }
    /**
     * Добавляет условие `vatCertificateDate!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `vatCertificateDate` в документации.
     * 2. Добавляет условие, где поле `vatCertificateDate` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatCertificateDateNot(mixed $value): self
    {
        return $this->ne('vatCertificateDate', $value);
    }
    /**
     * Добавляет условие `vatCertificateDate~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `vatCertificateDate` в документации.
     * 2. Добавляет условие, где поле `vatCertificateDate` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatCertificateDateContains(mixed $value): self
    {
        return $this->contains('vatCertificateDate', $value);
    }
    /**
     * Добавляет условие `vatCertificateDate~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `vatCertificateDate` в документации.
     * 2. Добавляет условие, где поле `vatCertificateDate` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatCertificateDateStartsWith(mixed $value): self
    {
        return $this->startsWith('vatCertificateDate', $value);
    }
    /**
     * Добавляет условие `vatCertificateDate=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `vatCertificateDate` в документации.
     * 2. Добавляет условие, где поле `vatCertificateDate` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatCertificateDateEndsWith(mixed $value): self
    {
        return $this->endsWith('vatCertificateDate', $value);
    }
    /**
     * Добавляет условие `vatCertificateNumber=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `vatCertificateNumber` в документации.
     * 2. Добавляет условие, где поле `vatCertificateNumber` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatCertificateNumber(mixed $value): self
    {
        return $this->eq('vatCertificateNumber', $value);
    }
    /**
     * Добавляет условие `vatCertificateNumber!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `vatCertificateNumber` в документации.
     * 2. Добавляет условие, где поле `vatCertificateNumber` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatCertificateNumberNot(mixed $value): self
    {
        return $this->ne('vatCertificateNumber', $value);
    }
    /**
     * Добавляет условие `vatCertificateNumber~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `vatCertificateNumber` в документации.
     * 2. Добавляет условие, где поле `vatCertificateNumber` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatCertificateNumberContains(mixed $value): self
    {
        return $this->contains('vatCertificateNumber', $value);
    }
    /**
     * Добавляет условие `vatCertificateNumber~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `vatCertificateNumber` в документации.
     * 2. Добавляет условие, где поле `vatCertificateNumber` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatCertificateNumberStartsWith(mixed $value): self
    {
        return $this->startsWith('vatCertificateNumber', $value);
    }
    /**
     * Добавляет условие `vatCertificateNumber=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `vatCertificateNumber` в документации.
     * 2. Добавляет условие, где поле `vatCertificateNumber` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatCertificateNumberEndsWith(mixed $value): self
    {
        return $this->endsWith('vatCertificateNumber', $value);
    }
    /**
     * Добавляет условие `vatPayerRegCode=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `vatPayerRegCode` в документации.
     * 2. Добавляет условие, где поле `vatPayerRegCode` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatPayerRegCode(mixed $value): self
    {
        return $this->eq('vatPayerRegCode', $value);
    }
    /**
     * Добавляет условие `vatPayerRegCode!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `vatPayerRegCode` в документации.
     * 2. Добавляет условие, где поле `vatPayerRegCode` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatPayerRegCodeNot(mixed $value): self
    {
        return $this->ne('vatPayerRegCode', $value);
    }
    /**
     * Добавляет условие `vatPayerRegCode~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `vatPayerRegCode` в документации.
     * 2. Добавляет условие, где поле `vatPayerRegCode` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatPayerRegCodeContains(mixed $value): self
    {
        return $this->contains('vatPayerRegCode', $value);
    }
    /**
     * Добавляет условие `vatPayerRegCode~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `vatPayerRegCode` в документации.
     * 2. Добавляет условие, где поле `vatPayerRegCode` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatPayerRegCodeStartsWith(mixed $value): self
    {
        return $this->startsWith('vatPayerRegCode', $value);
    }
    /**
     * Добавляет условие `vatPayerRegCode=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `vatPayerRegCode` в документации.
     * 2. Добавляет условие, где поле `vatPayerRegCode` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function vatPayerRegCodeEndsWith(mixed $value): self
    {
        return $this->endsWith('vatPayerRegCode', $value);
    }
}
