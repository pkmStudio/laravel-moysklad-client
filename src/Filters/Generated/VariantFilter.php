<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters\Generated;

use PkmStudio\MoySkladClient\Filters\AbstractEntityFilter;

/**
 * Фильтр сущности `variant` из документации Remap 1.2.
 */
final readonly class VariantFilter extends AbstractEntityFilter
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
     * Добавляет условие `article=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `article` в документации.
     * 2. Добавляет условие, где поле `article` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function article(mixed $value): self
    {
        return $this->eq('article', $value);
    }
    /**
     * Добавляет условие `article!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `article` в документации.
     * 2. Добавляет условие, где поле `article` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function articleNot(mixed $value): self
    {
        return $this->ne('article', $value);
    }
    /**
     * Добавляет условие `article~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `article` в документации.
     * 2. Добавляет условие, где поле `article` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function articleContains(mixed $value): self
    {
        return $this->contains('article', $value);
    }
    /**
     * Добавляет условие `article~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `article` в документации.
     * 2. Добавляет условие, где поле `article` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function articleStartsWith(mixed $value): self
    {
        return $this->startsWith('article', $value);
    }
    /**
     * Добавляет условие `article=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `article` в документации.
     * 2. Добавляет условие, где поле `article` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function articleEndsWith(mixed $value): self
    {
        return $this->endsWith('article', $value);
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
