<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters\Generated;

use PkmStudio\MoySkladClient\Filters\AbstractEntityFilter;

/**
 * Фильтр сущности `consignment` из документации Remap 1.2.
 */
final readonly class ConsignmentFilter extends AbstractEntityFilter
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
     * Добавляет условие `barcodes=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `barcodes` в документации.
     * 2. Добавляет условие, где поле `barcodes` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function barcodes(mixed $value): self
    {
        return $this->eq('barcodes', $value);
    }
    /**
     * Добавляет условие `barcodes!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `barcodes` в документации.
     * 2. Добавляет условие, где поле `barcodes` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function barcodesNot(mixed $value): self
    {
        return $this->ne('barcodes', $value);
    }
    /**
     * Добавляет условие `barcodes~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `barcodes` в документации.
     * 2. Добавляет условие, где поле `barcodes` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function barcodesContains(mixed $value): self
    {
        return $this->contains('barcodes', $value);
    }
    /**
     * Добавляет условие `barcodes~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `barcodes` в документации.
     * 2. Добавляет условие, где поле `barcodes` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function barcodesStartsWith(mixed $value): self
    {
        return $this->startsWith('barcodes', $value);
    }
    /**
     * Добавляет условие `barcodes=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `barcodes` в документации.
     * 2. Добавляет условие, где поле `barcodes` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function barcodesEndsWith(mixed $value): self
    {
        return $this->endsWith('barcodes', $value);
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
     * Добавляет условие `expiryDate=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `expiryDate` в документации.
     * 2. Добавляет условие, где поле `expiryDate` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function expiryDate(mixed $value): self
    {
        return $this->eq('expiryDate', $value);
    }
    /**
     * Добавляет условие `expiryDate!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `expiryDate` в документации.
     * 2. Добавляет условие, где поле `expiryDate` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function expiryDateNot(mixed $value): self
    {
        return $this->ne('expiryDate', $value);
    }
    /**
     * Добавляет условие `expiryDate>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `expiryDate` в документации.
     * 2. Добавляет условие, где поле `expiryDate` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function expiryDateGreaterThan(mixed $value): self
    {
        return $this->gt('expiryDate', $value);
    }
    /**
     * Добавляет условие `expiryDate>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `expiryDate` в документации.
     * 2. Добавляет условие, где поле `expiryDate` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function expiryDateGreaterOrEqual(mixed $value): self
    {
        return $this->gte('expiryDate', $value);
    }
    /**
     * Добавляет условие `expiryDate<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `expiryDate` в документации.
     * 2. Добавляет условие, где поле `expiryDate` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function expiryDateLessThan(mixed $value): self
    {
        return $this->lt('expiryDate', $value);
    }
    /**
     * Добавляет условие `expiryDate<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `expiryDate` в документации.
     * 2. Добавляет условие, где поле `expiryDate` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function expiryDateLessOrEqual(mixed $value): self
    {
        return $this->lte('expiryDate', $value);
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
     * Добавляет условие `label=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `label` в документации.
     * 2. Добавляет условие, где поле `label` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function label(mixed $value): self
    {
        return $this->eq('label', $value);
    }
    /**
     * Добавляет условие `label!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `label` в документации.
     * 2. Добавляет условие, где поле `label` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function labelNot(mixed $value): self
    {
        return $this->ne('label', $value);
    }
    /**
     * Добавляет условие `label~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `label` в документации.
     * 2. Добавляет условие, где поле `label` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function labelContains(mixed $value): self
    {
        return $this->contains('label', $value);
    }
    /**
     * Добавляет условие `label~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `label` в документации.
     * 2. Добавляет условие, где поле `label` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function labelStartsWith(mixed $value): self
    {
        return $this->startsWith('label', $value);
    }
    /**
     * Добавляет условие `label=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `label` в документации.
     * 2. Добавляет условие, где поле `label` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function labelEndsWith(mixed $value): self
    {
        return $this->endsWith('label', $value);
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
