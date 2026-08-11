<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO строки batch-ответа Remap 1.2 с частичной ошибкой.
 *
 * В успешных строках SDK возвращает конкретный DTO сущности. Если строка содержит
 * `errors`, она гидратируется в этот DTO, чтобы ошибка не потерялась в `additionalProperties`
 * обычной сущности.
 */
readonly class BatchResultDto implements MoySkladDtoInterface
{
    /**
     * @param array<int, array<string, mixed>> $errors
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MoySkladDtoInterface $entity = null,
        public array $errors = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            errors: isset($data['errors']) && is_array($data['errors']) ? $data['errors'] : [],
            additionalProperties: array_diff_key($data, array_flip(['errors'])),
        );
    }

    /**
     * @template T of MoySkladDtoInterface
     *
     * @param class-string<T> $dtoClass
     * @param array<string, mixed> $data
     */
    public static function fromBatchRow(string $dtoClass, array $data): static
    {
        if (! isset($data['errors']) || ! is_array($data['errors'])) {
            return new static(entity: $dtoClass::fromArray($data));
        }

        return static::fromArray($data);
    }

    public function failed(): bool
    {
        return $this->errors !== [];
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'entity' => $this->entity?->toArray(),
            'errors' => $this->errors,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}

