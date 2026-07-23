<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO результата удаления Remap 1.2.
 *
 * Хранит metadata удаляемой сущности и список ошибок, если batch delete вернул
 * частичный результат.
 */
final readonly class DeleteResultDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $errors
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public array $errors = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            errors: isset($data['errors']) && is_array($data['errors']) ? $data['errors'] : [],
            additionalProperties: array_diff_key($data, array_flip(['meta', 'errors'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'errors' => $this->errors,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
