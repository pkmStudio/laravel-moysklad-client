<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

use Countable;
use IteratorAggregate;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use Traversable;

/**
 * Typed collection DTO для списков и batch payload'ов МойСклад.
 *
 * @template T of MoySkladDtoInterface
 *
 * @implements IteratorAggregate<int, T>
 */
final readonly class MoySkladDtoCollection implements Countable, IteratorAggregate
{
    /** @var array<int, T> */
    private array $items;

    /**
     * @param  array<int, T>  $items
     */
    public function __construct(array $items = [])
    {
        foreach ($items as $item) {
            if (! $item instanceof MoySkladDtoInterface) {
                throw new \InvalidArgumentException('MoySkladDtoCollection accepts only MoySkladDtoInterface items.');
            }
        }

        $this->items = array_values($items);
    }

    /**
     * @template TDto of MoySkladDtoInterface
     *
     * @param  class-string<TDto>  $dtoClass
     * @param  array<int, array<string, mixed>>  $rows
     * @return self<TDto>
     */
    public static function fromRows(string $dtoClass, array $rows): self
    {
        return new self(array_map(
            static fn (array $row): MoySkladDtoInterface => $dtoClass::fromArray($row),
            $rows,
        ));
    }

    /**
     * Гидратирует batch-ответ, сохраняя частичные ошибки строк.
     *
     * @template TDto of MoySkladDtoInterface
     *
     * @param  class-string<TDto>  $dtoClass
     * @param  array<int, array<string, mixed>>  $rows
     * @return self<TDto|BatchResultDto|StateRowResultDto>
     */
    public static function fromBatchRows(string $dtoClass, array $rows): self
    {
        return new self(array_map(
            static function (array $row) use ($dtoClass): MoySkladDtoInterface {
                if (! isset($row['errors']) || ! is_array($row['errors'])) {
                    return $dtoClass::fromArray($row);
                }

                if ($dtoClass === StateDto::class) {
                    return StateRowResultDto::fromArray($row);
                }

                return BatchResultDto::fromBatchRow($dtoClass, $row);
            },
            $rows,
        ));
    }

    public function count(): int
    {
        return count($this->items);
    }

    /**
     * @return Traversable<int, T>
     */
    public function getIterator(): Traversable
    {
        yield from $this->items;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function toArray(): array
    {
        return array_map(
            static fn (MoySkladDtoInterface $item): array => $item->toArray(),
            $this->items,
        );
    }

    /**
     * @return array<int, T>
     */
    public function all(): array
    {
        return $this->items;
    }
}
