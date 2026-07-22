<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Filters;

abstract readonly class AbstractEntityFilter implements \Stringable
{
    protected function __construct(
        protected MoySkladFilter $filter,
    ) {}

    public static function make(): static
    {
        return new static(MoySkladFilter::make());
    }

    public static function raw(string $filter): static
    {
        return new static(MoySkladFilter::raw($filter));
    }

    public function and(self|string $filter): static
    {
        return new static($this->filter->and((string) $filter));
    }

    public function __toString(): string
    {
        return (string) $this->filter;
    }

    protected function eq(string $field, mixed $value): static
    {
        return new static($this->filter->eq($field, $value));
    }

    protected function ne(string $field, mixed $value): static
    {
        return new static($this->filter->ne($field, $value));
    }

    protected function contains(string $field, mixed $value): static
    {
        return new static($this->filter->contains($field, $value));
    }

    protected function startsWith(string $field, mixed $value): static
    {
        return new static($this->filter->startsWith($field, $value));
    }

    protected function endsWith(string $field, mixed $value): static
    {
        return new static($this->filter->endsWith($field, $value));
    }

    protected function gt(string $field, mixed $value): static
    {
        return new static($this->filter->gt($field, $value));
    }

    protected function gte(string $field, mixed $value): static
    {
        return new static($this->filter->gte($field, $value));
    }

    protected function lt(string $field, mixed $value): static
    {
        return new static($this->filter->lt($field, $value));
    }

    protected function lte(string $field, mixed $value): static
    {
        return new static($this->filter->lte($field, $value));
    }
}
