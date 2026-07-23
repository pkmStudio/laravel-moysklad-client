<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `NotificationChannelSettings` Remap 1.2.
 *
 * Хранит флаги доставки уведомлений по email, push и веб-интерфейсу.
 */
final readonly class NotificationChannelSettingsDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?bool $email = null,
        public ?bool $push = null,
        public ?bool $interfaceEnabled = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            email: isset($data['email']) ? (bool) $data['email'] : null,
            push: isset($data['push']) ? (bool) $data['push'] : null,
            interfaceEnabled: isset($data['interface']) ? (bool) $data['interface'] : null,
            additionalProperties: array_diff_key($data, array_flip(['email', 'push', 'interface'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'email' => $this->email,
            'push' => $this->push,
            'interface' => $this->interfaceEnabled,
        ]), static fn (mixed $value): bool => $value !== null);
    }
}
