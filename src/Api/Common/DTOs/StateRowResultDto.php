<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

/**
 * DTO строки batch-ответа для metadata states Remap 1.2.
 *
 * Успешные строки state batch обычно возвращаются как `StateDto`. Если строка содержит
 * `errors`, SDK гидратирует ее в этот DTO.
 */
final readonly class StateRowResultDto extends BatchResultDto
{
    /**
     * @param array<int, array<string, mixed>> $errors
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?StateDto $state = null,
        array $errors = [],
        private array $additionalProperties = [],
    ) {
        parent::__construct(entity: $state, errors: $errors, additionalProperties: $additionalProperties);
    }

    public static function fromArray(array $data): static
    {
        return new static(
            errors: isset($data['errors']) && is_array($data['errors']) ? $data['errors'] : [],
            additionalProperties: array_diff_key($data, array_flip(['errors'])),
        );
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromStateRow(array $data): static
    {
        if (! isset($data['errors']) || ! is_array($data['errors'])) {
            return new static(state: StateDto::fromArray($data));
        }

        return static::fromArray($data);
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'state' => $this->state?->toArray(),
            'errors' => $this->errors,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}

