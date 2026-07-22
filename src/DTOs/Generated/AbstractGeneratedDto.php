<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\DTOs\Generated;

use ArrayAccess;
use IteratorAggregate;
use JsonSerializable;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use Traversable;

/**
 * Базовый DTO для сгенерированных сущностей Remap 1.2.
 *
 * Конкретные DTO-классы фиксируют имя OpenAPI-схемы, а данные хранятся в исходной JSON-ready форме,
 * чтобы новые поля МойСклад не ломали SDK между обновлениями спецификации.
 *
 * @implements ArrayAccess<string, mixed>
 * @implements IteratorAggregate<string, mixed>
 */
abstract readonly class AbstractGeneratedDto implements ArrayAccess, IteratorAggregate, JsonSerializable, MoySkladDtoInterface
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function __construct(
        protected array $attributes = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): static
    {
        return new static($data);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->attributes[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->attributes);
    }

    public function with(string $key, mixed $value): static
    {
        $attributes = $this->attributes;
        $attributes[$key] = $value;

        return new static($attributes);
    }

    public function without(string $key): static
    {
        $attributes = $this->attributes;
        unset($attributes[$key]);

        return new static($attributes);
    }

    public function __get(string $key): mixed
    {
        return $this->get($key);
    }

    public function __isset(string $key): bool
    {
        return $this->has($key);
    }

    public function offsetExists(mixed $offset): bool
    {
        return is_string($offset) && $this->has($offset);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return is_string($offset) ? $this->get($offset) : null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        throw new \LogicException('Generated DTO is immutable. Use with() to create a changed copy.');
    }

    public function offsetUnset(mixed $offset): void
    {
        throw new \LogicException('Generated DTO is immutable. Use without() to create a changed copy.');
    }

    /**
     * @return Traversable<string, mixed>
     */
    public function getIterator(): Traversable
    {
        yield from $this->attributes;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->attributes;
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
