<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters\Generated;

use PkmStudio\MoySkladClient\Filters\AbstractEntityFilter;

/**
 * Фильтр сущности `product` из документации Remap 1.2.
 */
final readonly class ProductFilter extends AbstractEntityFilter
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
     * Добавляет условие `isSerialTrackable=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `isSerialTrackable` в документации.
     * 2. Добавляет условие, где поле `isSerialTrackable` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function isSerialTrackable(mixed $value): self
    {
        return $this->eq('isSerialTrackable', $value);
    }
    /**
     * Добавляет условие `isSerialTrackable!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `isSerialTrackable` в документации.
     * 2. Добавляет условие, где поле `isSerialTrackable` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function isSerialTrackableNot(mixed $value): self
    {
        return $this->ne('isSerialTrackable', $value);
    }
    /**
     * Добавляет условие `minimumBalance=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `minimumBalance` в документации.
     * 2. Добавляет условие, где поле `minimumBalance` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function minimumBalance(mixed $value): self
    {
        return $this->eq('minimumBalance', $value);
    }
    /**
     * Добавляет условие `minimumBalance!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `minimumBalance` в документации.
     * 2. Добавляет условие, где поле `minimumBalance` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function minimumBalanceNot(mixed $value): self
    {
        return $this->ne('minimumBalance', $value);
    }
    /**
     * Добавляет условие `minimumBalance>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `minimumBalance` в документации.
     * 2. Добавляет условие, где поле `minimumBalance` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function minimumBalanceGreaterThan(mixed $value): self
    {
        return $this->gt('minimumBalance', $value);
    }
    /**
     * Добавляет условие `minimumBalance>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `minimumBalance` в документации.
     * 2. Добавляет условие, где поле `minimumBalance` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function minimumBalanceGreaterOrEqual(mixed $value): self
    {
        return $this->gte('minimumBalance', $value);
    }
    /**
     * Добавляет условие `minimumBalance<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `minimumBalance` в документации.
     * 2. Добавляет условие, где поле `minimumBalance` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function minimumBalanceLessThan(mixed $value): self
    {
        return $this->lt('minimumBalance', $value);
    }
    /**
     * Добавляет условие `minimumBalance<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `minimumBalance` в документации.
     * 2. Добавляет условие, где поле `minimumBalance` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function minimumBalanceLessOrEqual(mixed $value): self
    {
        return $this->lte('minimumBalance', $value);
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
     * Добавляет условие `pathName=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `pathName` в документации.
     * 2. Добавляет условие, где поле `pathName` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function pathName(mixed $value): self
    {
        return $this->eq('pathName', $value);
    }
    /**
     * Добавляет условие `pathName!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `pathName` в документации.
     * 2. Добавляет условие, где поле `pathName` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function pathNameNot(mixed $value): self
    {
        return $this->ne('pathName', $value);
    }
    /**
     * Добавляет условие `pathName~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~` описан для поля `pathName` в документации.
     * 2. Добавляет условие, где поле `pathName` содержит переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function pathNameContains(mixed $value): self
    {
        return $this->contains('pathName', $value);
    }
    /**
     * Добавляет условие `pathName~=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `~=` описан для поля `pathName` в документации.
     * 2. Добавляет условие, где поле `pathName` начинается с переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function pathNameStartsWith(mixed $value): self
    {
        return $this->startsWith('pathName', $value);
    }
    /**
     * Добавляет условие `pathName=~...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=~` описан для поля `pathName` в документации.
     * 2. Добавляет условие, где поле `pathName` заканчивается на переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `~`, `~=`, `=~`.
     */
    public function pathNameEndsWith(mixed $value): self
    {
        return $this->endsWith('pathName', $value);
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
     * Добавляет условие `supplier=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `supplier` в документации.
     * 2. Добавляет условие, где поле `supplier` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function supplier(mixed $value): self
    {
        return $this->eq('supplier', $value);
    }
    /**
     * Добавляет условие `supplier!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `supplier` в документации.
     * 2. Добавляет условие, где поле `supplier` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`.
     */
    public function supplierNot(mixed $value): self
    {
        return $this->ne('supplier', $value);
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
    /**
     * Добавляет условие `volume=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `volume` в документации.
     * 2. Добавляет условие, где поле `volume` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function volume(mixed $value): self
    {
        return $this->eq('volume', $value);
    }
    /**
     * Добавляет условие `volume!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `volume` в документации.
     * 2. Добавляет условие, где поле `volume` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function volumeNot(mixed $value): self
    {
        return $this->ne('volume', $value);
    }
    /**
     * Добавляет условие `volume>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `volume` в документации.
     * 2. Добавляет условие, где поле `volume` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function volumeGreaterThan(mixed $value): self
    {
        return $this->gt('volume', $value);
    }
    /**
     * Добавляет условие `volume>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `volume` в документации.
     * 2. Добавляет условие, где поле `volume` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function volumeGreaterOrEqual(mixed $value): self
    {
        return $this->gte('volume', $value);
    }
    /**
     * Добавляет условие `volume<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `volume` в документации.
     * 2. Добавляет условие, где поле `volume` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function volumeLessThan(mixed $value): self
    {
        return $this->lt('volume', $value);
    }
    /**
     * Добавляет условие `volume<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `volume` в документации.
     * 2. Добавляет условие, где поле `volume` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function volumeLessOrEqual(mixed $value): self
    {
        return $this->lte('volume', $value);
    }
    /**
     * Добавляет условие `weight=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `=` описан для поля `weight` в документации.
     * 2. Добавляет условие, где поле `weight` равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function weight(mixed $value): self
    {
        return $this->eq('weight', $value);
    }
    /**
     * Добавляет условие `weight!=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `!=` описан для поля `weight` в документации.
     * 2. Добавляет условие, где поле `weight` не равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function weightNot(mixed $value): self
    {
        return $this->ne('weight', $value);
    }
    /**
     * Добавляет условие `weight>...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>` описан для поля `weight` в документации.
     * 2. Добавляет условие, где поле `weight` больше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function weightGreaterThan(mixed $value): self
    {
        return $this->gt('weight', $value);
    }
    /**
     * Добавляет условие `weight>=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `>=` описан для поля `weight` в документации.
     * 2. Добавляет условие, где поле `weight` больше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function weightGreaterOrEqual(mixed $value): self
    {
        return $this->gte('weight', $value);
    }
    /**
     * Добавляет условие `weight<...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<` описан для поля `weight` в документации.
     * 2. Добавляет условие, где поле `weight` меньше переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function weightLessThan(mixed $value): self
    {
        return $this->lt('weight', $value);
    }
    /**
     * Добавляет условие `weight<=...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `<=` описан для поля `weight` в документации.
     * 2. Добавляет условие, где поле `weight` меньше или равен переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `=`, `!=`, `<`, `>`, `<=`, `>=`.
     */
    public function weightLessOrEqual(mixed $value): self
    {
        return $this->lte('weight', $value);
    }
}
