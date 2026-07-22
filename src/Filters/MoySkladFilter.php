<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters;

/**
 * Value object для строки `filter` Remap 1.2.
 */
final readonly class MoySkladFilter implements \Stringable
{
    /**
     * @param  array<int, string>  $conditions
     */
    private function __construct(
        private array $conditions = [],
    ) {}

    public static function make(): self
    {
        return new self;
    }

    public static function raw(string $filter): self
    {
        return new self([$filter]);
    }

    public function eq(string $field, mixed $value): self
    {
        return $this->condition($field, '=', $value);
    }

    public function ne(string $field, mixed $value): self
    {
        return $this->condition($field, '!=', $value);
    }

    public function gt(string $field, mixed $value): self
    {
        return $this->condition($field, '>', $value);
    }

    public function gte(string $field, mixed $value): self
    {
        return $this->condition($field, '>=', $value);
    }

    public function lt(string $field, mixed $value): self
    {
        return $this->condition($field, '<', $value);
    }

    public function lte(string $field, mixed $value): self
    {
        return $this->condition($field, '<=', $value);
    }

    public function contains(string $field, mixed $value): self
    {
        return $this->condition($field, '~', $value);
    }

    public function startsWith(string $field, mixed $value): self
    {
        return $this->condition($field, '~=', $value);
    }

    public function endsWith(string $field, mixed $value): self
    {
        return $this->condition($field, '=~', $value);
    }

    public function and(self|string ...$filters): self
    {
        $conditions = $this->conditions;

        foreach ($filters as $filter) {
            $value = (string) $filter;

            if ($value !== '') {
                $conditions[] = $value;
            }
        }

        return new self($conditions);
    }

    public function isEmpty(): bool
    {
        return $this->conditions === [];
    }

    public function __toString(): string
    {
        return implode(';', $this->conditions);
    }

    private function condition(string $field, string $operator, mixed $value): self
    {
        $conditions = $this->conditions;
        $conditions[] = $field.$operator.$this->value($value);

        return new self($conditions);
    }

    private function value(mixed $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }

        return (string) $value;
    }
}
