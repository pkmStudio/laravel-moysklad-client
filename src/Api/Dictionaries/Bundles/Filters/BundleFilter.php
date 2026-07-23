<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class BundleFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует комплекты по артикулу.
     *
     * Шаги:
     * 1. Принимает точное значение поля `article`.
     * 2. Добавляет условие `article=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function article(string $value): self
    {
        return $this->where('article', '=', $value);
    }

    /**
     * Фильтрует комплекты, у которых артикул содержит строку.
     *
     * Шаги:
     * 1. Принимает часть значения поля `article`.
     * 2. Добавляет условие `article~value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function articleContains(string $value): self
    {
        return $this->where('article', '~', $value);
    }

    /**
     * Фильтрует комплекты по имени.
     *
     * Шаги:
     * 1. Принимает точное значение поля `name`.
     * 2. Добавляет условие `name=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function name(string $value): self
    {
        return $this->where('name', '=', $value);
    }

    /**
     * Фильтрует комплекты, у которых имя содержит строку.
     *
     * Шаги:
     * 1. Принимает часть значения поля `name`.
     * 2. Добавляет условие `name~value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function nameContains(string $value): self
    {
        return $this->where('name', '~', $value);
    }

    /**
     * Фильтрует комплекты по архивности.
     *
     * Шаги:
     * 1. Принимает boolean-значение поля `archived`.
     * 2. Добавляет условие `archived=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function archived(bool $value): self
    {
        return $this->where('archived', '=', $value);
    }

    /**
     * Фильтрует комплекты по коду.
     *
     * Шаги:
     * 1. Принимает точное значение поля `code`.
     * 2. Добавляет условие `code=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function code(string $value): self
    {
        return $this->where('code', '=', $value);
    }

    /**
     * Фильтрует комплекты по внешнему коду.
     *
     * Шаги:
     * 1. Принимает точное значение поля `externalCode`.
     * 2. Добавляет условие `externalCode=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function externalCode(string $value): self
    {
        return $this->where('externalCode', '=', $value);
    }

    /**
     * Фильтрует комплекты по ID.
     *
     * Шаги:
     * 1. Принимает UUID комплекта.
     * 2. Добавляет условие `id=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function id(string $value): self
    {
        return $this->where('id', '=', $value);
    }

    /**
     * Фильтрует комплекты по имени группы.
     *
     * Шаги:
     * 1. Принимает значение поля `pathName`.
     * 2. Добавляет условие `pathName=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function pathName(string $value): self
    {
        return $this->where('pathName', '=', $value);
    }

    /**
     * Фильтрует комплекты по общему доступу.
     *
     * Шаги:
     * 1. Принимает boolean-значение поля `shared`.
     * 2. Добавляет условие `shared=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function shared(bool $value): self
    {
        return $this->where('shared', '=', $value);
    }

    /**
     * Фильтрует комплекты, обновленные после указанной даты.
     *
     * Шаги:
     * 1. Принимает дату в формате Remap.
     * 2. Добавляет условие `updated>value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function updatedAfter(string $value): self
    {
        return $this->where('updated', '>', $value);
    }

    /**
     * Фильтрует комплекты с весом больше указанного.
     *
     * Шаги:
     * 1. Принимает минимальное значение поля `weight`.
     * 2. Добавляет условие `weight>value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function weightGreaterThan(int|float $value): self
    {
        return $this->where('weight', '>', $value);
    }

    /**
     * Фильтрует комплекты с объемом больше указанного.
     *
     * Шаги:
     * 1. Принимает минимальное значение поля `volume`.
     * 2. Добавляет условие `volume>value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function volumeGreaterThan(int|float $value): self
    {
        return $this->where('volume', '>', $value);
    }

    /**
     * Добавляет произвольное условие filter для поля комплекта.
     *
     * Шаги:
     * 1. Принимает имя поля, оператор и значение.
     * 2. Приводит значение к формату строки filter Remap.
     * 3. Добавляет условие в общий filter через `;`.
     */
    public function where(string $field, string $operator, string|int|float|bool $value): self
    {
        $this->parts[] = $field.$operator.$this->format($value);

        return $this;
    }

    public function __toString(): string
    {
        return implode(';', $this->parts);
    }

    private function format(string|int|float|bool $value): string
    {
        return match (true) {
            is_bool($value) => $value ? 'true' : 'false',
            default => (string) $value,
        };
    }
}
