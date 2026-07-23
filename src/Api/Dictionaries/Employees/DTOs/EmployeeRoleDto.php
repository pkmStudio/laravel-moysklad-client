<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `EmployeeRole` Remap 1.2.
 *
 * Хранит metadata роли сотрудника и карту permissions для индивидуальной роли.
 */
final readonly class EmployeeRoleDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $permissions
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public array $permissions = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            permissions: isset($data['permissions']) && is_array($data['permissions']) ? $data['permissions'] : [],
            additionalProperties: array_diff_key($data, array_flip(['meta', 'permissions'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'permissions' => $this->permissions,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
