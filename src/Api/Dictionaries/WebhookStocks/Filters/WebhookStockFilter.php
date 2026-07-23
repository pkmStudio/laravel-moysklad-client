<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\Filters;

use PkmStudio\MoySkladClient\Contracts\MoySkladFilterInterface;

final class WebhookStockFilter implements MoySkladFilterInterface
{
    /** @var array<int, string> */
    private array $parts = [];

    public static function make(): self
    {
        return new self;
    }

    /**
     * Фильтрует вебхуки на изменение остатков по типу остатков.
     *
     * Шаги:
     * 1. Принимает значение поля `stockType` (`stock`).
     * 2. Добавляет условие `stockType=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function stockType(string $value): self
    {
        return $this->where('stockType', '=', $value);
    }

    /**
     * Фильтрует вебхуки на изменение остатков по типу отчета.
     *
     * Шаги:
     * 1. Принимает значение поля `reportType` (`all` или `bystore`).
     * 2. Добавляет условие `reportType=value` в строку filter.
     * 3. Возвращает текущий filter builder для цепочки вызовов.
     */
    public function reportType(string $value): self
    {
        return $this->where('reportType', '=', $value);
    }

    /**
     * Фильтрует вебхуки на изменение остатков по URL.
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
     * Фильтрует вебхуки на изменение остатков по состоянию включения.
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
     * Добавляет произвольное условие filter для поля вебхука на изменение остатков.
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
