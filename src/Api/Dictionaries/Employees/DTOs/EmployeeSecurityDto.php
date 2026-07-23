<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Employees\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `EmployeeSecurity` Remap 1.2.
 *
 * Хранит права доступа сотрудника: активность, логин, email, группу, ограничения по IP и роль.
 */
final readonly class EmployeeSecurityDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $group
     * @param array<int, string> $authorizedHosts
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?bool $isActive = null,
        public ?string $login = null,
        public ?string $email = null,
        public array $group = [],
        public array $authorizedHosts = [],
        public ?string $authorizedIpNetwork = null,
        public ?string $authorizedIpNetmask = null,
        public ?EmployeeRoleDto $role = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            isActive: isset($data['isActive']) ? (bool) $data['isActive'] : null,
            login: isset($data['login']) ? (string) $data['login'] : null,
            email: isset($data['email']) ? (string) $data['email'] : null,
            group: isset($data['group']) && is_array($data['group']) ? $data['group'] : [],
            authorizedHosts: isset($data['authorizedHosts']) && is_array($data['authorizedHosts'])
                ? array_map('strval', $data['authorizedHosts'])
                : [],
            authorizedIpNetwork: isset($data['authorizedIpNetwork']) ? (string) $data['authorizedIpNetwork'] : null,
            authorizedIpNetmask: isset($data['authorizedIpNetmask']) ? (string) $data['authorizedIpNetmask'] : null,
            role: isset($data['role']) && is_array($data['role']) ? EmployeeRoleDto::fromArray($data['role']) : null,
            additionalProperties: array_diff_key($data, array_flip([
                'isActive',
                'login',
                'email',
                'group',
                'authorizedHosts',
                'authorizedIpNetwork',
                'authorizedIpNetmask',
                'role',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'isActive' => $this->isActive,
            'login' => $this->login,
            'email' => $this->email,
            'group' => $this->group,
            'authorizedHosts' => $this->authorizedHosts,
            'authorizedIpNetwork' => $this->authorizedIpNetwork,
            'authorizedIpNetmask' => $this->authorizedIpNetmask,
            'role' => $this->role?->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
