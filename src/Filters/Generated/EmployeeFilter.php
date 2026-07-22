<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters\Generated;

use PkmStudio\MoySkladClient\Filters\AbstractEntityFilter;

/**
 * Фильтр сущности `employee` из документации Remap 1.2.
 */
final readonly class EmployeeFilter extends AbstractEntityFilter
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
     * Добавляет условие `firstName=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `firstName` в документации.
     * 2. Добавляет условие, где поле `firstName` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function firstName(mixed $value): self
    {
        return $this->eq('firstName', $value);
    }
    /**
     * Добавляет условие `firstName!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `firstName` в документации.
     * 2. Добавляет условие, где поле `firstName` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function firstNameNot(mixed $value): self
    {
        return $this->ne('firstName', $value);
    }
    /**
     * Добавляет условие `firstName~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `firstName` в документации.
     * 2. Добавляет условие, где поле `firstName` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function firstNameContains(mixed $value): self
    {
        return $this->contains('firstName', $value);
    }
    /**
     * Добавляет условие `firstName~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `firstName` в документации.
     * 2. Добавляет условие, где поле `firstName` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function firstNameStartsWith(mixed $value): self
    {
        return $this->startsWith('firstName', $value);
    }
    /**
     * Добавляет условие `firstName=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `firstName` в документации.
     * 2. Добавляет условие, где поле `firstName` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function firstNameEndsWith(mixed $value): self
    {
        return $this->endsWith('firstName', $value);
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
     * Добавляет условие `lastName=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `lastName` в документации.
     * 2. Добавляет условие, где поле `lastName` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function lastName(mixed $value): self
    {
        return $this->eq('lastName', $value);
    }
    /**
     * Добавляет условие `lastName!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `lastName` в документации.
     * 2. Добавляет условие, где поле `lastName` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function lastNameNot(mixed $value): self
    {
        return $this->ne('lastName', $value);
    }
    /**
     * Добавляет условие `lastName~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `lastName` в документации.
     * 2. Добавляет условие, где поле `lastName` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function lastNameContains(mixed $value): self
    {
        return $this->contains('lastName', $value);
    }
    /**
     * Добавляет условие `lastName~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `lastName` в документации.
     * 2. Добавляет условие, где поле `lastName` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function lastNameStartsWith(mixed $value): self
    {
        return $this->startsWith('lastName', $value);
    }
    /**
     * Добавляет условие `lastName=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `lastName` в документации.
     * 2. Добавляет условие, где поле `lastName` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function lastNameEndsWith(mixed $value): self
    {
        return $this->endsWith('lastName', $value);
    }
    /**
     * Добавляет условие `middleName=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `middleName` в документации.
     * 2. Добавляет условие, где поле `middleName` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function middleName(mixed $value): self
    {
        return $this->eq('middleName', $value);
    }
    /**
     * Добавляет условие `middleName!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `middleName` в документации.
     * 2. Добавляет условие, где поле `middleName` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function middleNameNot(mixed $value): self
    {
        return $this->ne('middleName', $value);
    }
    /**
     * Добавляет условие `middleName~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `middleName` в документации.
     * 2. Добавляет условие, где поле `middleName` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function middleNameContains(mixed $value): self
    {
        return $this->contains('middleName', $value);
    }
    /**
     * Добавляет условие `middleName~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `middleName` в документации.
     * 2. Добавляет условие, где поле `middleName` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function middleNameStartsWith(mixed $value): self
    {
        return $this->startsWith('middleName', $value);
    }
    /**
     * Добавляет условие `middleName=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `middleName` в документации.
     * 2. Добавляет условие, где поле `middleName` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function middleNameEndsWith(mixed $value): self
    {
        return $this->endsWith('middleName', $value);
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
     * Добавляет условие `uid=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `uid` в документации.
     * 2. Добавляет условие, где поле `uid` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function uid(mixed $value): self
    {
        return $this->eq('uid', $value);
    }
    /**
     * Добавляет условие `uid!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `uid` в документации.
     * 2. Добавляет условие, где поле `uid` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function uidNot(mixed $value): self
    {
        return $this->ne('uid', $value);
    }
    /**
     * Добавляет условие `uid~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `uid` в документации.
     * 2. Добавляет условие, где поле `uid` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function uidContains(mixed $value): self
    {
        return $this->contains('uid', $value);
    }
    /**
     * Добавляет условие `uid~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `uid` в документации.
     * 2. Добавляет условие, где поле `uid` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function uidStartsWith(mixed $value): self
    {
        return $this->startsWith('uid', $value);
    }
    /**
     * Добавляет условие `uid=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `uid` в документации.
     * 2. Добавляет условие, где поле `uid` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function uidEndsWith(mixed $value): self
    {
        return $this->endsWith('uid', $value);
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
