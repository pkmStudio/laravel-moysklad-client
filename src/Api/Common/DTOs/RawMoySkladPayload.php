<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * Внутренний compatibility DTO для старых array-based endpoint'ов.
 *
 * Новые endpoint'ы должны использовать предметные DTO сущностей, а не этот класс.
 */
final readonly class RawMoySkladPayload implements MoySkladDtoInterface
{
    /**
     * @param  array<mixed>  $data
     */
    private function __construct(
        private array $data,
    ) {}

    /**
     * @param  array<mixed>  $data
     */
    public static function fromArray(array $data): static
    {
        return new static($data);
    }

    /**
     * @return array<mixed>
     */
    public function toArray(): array
    {
        return $this->data;
    }
}
