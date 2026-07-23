<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `NotificationGroupSettings` Remap 1.2.
 *
 * Хранит признак активности группы уведомлений и настройки каналов доставки.
 */
final readonly class NotificationGroupSettingsDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?bool $enabled = null,
        public ?NotificationChannelSettingsDto $channelsEnabled = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            enabled: isset($data['enabled']) ? (bool) $data['enabled'] : null,
            channelsEnabled: isset($data['channelsEnabled']) && is_array($data['channelsEnabled'])
                ? NotificationChannelSettingsDto::fromArray($data['channelsEnabled'])
                : null,
            additionalProperties: array_diff_key($data, array_flip(['enabled', 'channelsEnabled'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'enabled' => $this->enabled,
            'channelsEnabled' => $this->channelsEnabled?->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
