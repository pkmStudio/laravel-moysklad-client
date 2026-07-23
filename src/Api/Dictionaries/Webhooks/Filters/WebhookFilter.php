<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class WebhookFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует вебхуки по типу сущности.
     *
     * Шаги:
     * 1. Принимает значение поля `entityType`.
     * 2. Добавляет условие `entityType=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function entityType(string $value): self
    {
        return $this->where('entityType', '=', $value);
    }

    /**
     * Фильтрует вебхуки по URL.
     *
     * Шаги:
     * 1. Принимает точное значение поля `url`.
     * 2. Добавляет условие `url=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function url(string $value): self
    {
        return $this->where('url', '=', $value);
    }

    /**
     * Фильтрует вебхуки по состоянию включения.
     *
     * Шаги:
     * 1. Принимает boolean-значение поля `enabled`.
     * 2. Добавляет условие `enabled=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function enabled(bool $value): self
    {
        return $this->where('enabled', '=', $value);
    }

    /**
     * Фильтрует вебхуки по отслеживаемому действию.
     *
     * Шаги:
     * 1. Принимает значение поля `action` (`CREATE`, `UPDATE`, `DELETE`, `PROCESSED`).
     * 2. Добавляет условие `action=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function action(string $value): self
    {
        return $this->where('action', '=', $value);
    }

    /**
     * Фильтрует вебхуки по режиму diff.
     *
     * Шаги:
     * 1. Принимает значение поля `diffType` (`NONE` или `FIELDS`).
     * 2. Добавляет условие `diffType=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function diffType(string $value): self
    {
        return $this->where('diffType', '=', $value);
    }

    /**
     * Добавляет произвольное условие filter для поля вебхука.
     *
     * Шаги:
     * 1. Принимает имя поля, оператор и значение.
     * 2. Форматирует boolean-значения как `true`/`false`.
     * 3. Добавляет условие в строку filter и возвращает текущий builder.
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
