<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `State` Remap 1.2.
 *
 * Хранит статус сущности: имя, цвет, тип статуса, тип связанной сущности и metadata.
 */
final readonly class StateDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $name = null,
        public ?string $accountId = null,
        public ?int $color = null,
        public ?string $entityType = null,
        public ?string $stateType = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            color: isset($data['color']) ? (int) $data['color'] : null,
            entityType: isset($data['entityType']) ? (string) $data['entityType'] : null,
            stateType: isset($data['stateType']) ? (string) $data['stateType'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'name',
                'accountId',
                'color',
                'entityType',
                'stateType',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'name' => $this->name,
            'accountId' => $this->accountId,
            'color' => $this->color,
            'entityType' => $this->entityType,
            'stateType' => $this->stateType,
        ]), static fn (mixed $value): bool => $value !== null);
    }
}
