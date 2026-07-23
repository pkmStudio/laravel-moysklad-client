<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `NotificationSettings` Remap 1.2.
 *
 * Хранит настройки уведомлений текущего пользователя по группам: заказы, обмен, счета, розница,
 * сценарии, склад, задачи, упоминания, интернет-магазины и отслеживаемые события.
 */
final readonly class NotificationSettingsDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?NotificationGroupSettingsDto $customerOrder = null,
        public ?NotificationGroupSettingsDto $dataExchange = null,
        public ?NotificationGroupSettingsDto $invoice = null,
        public ?NotificationGroupSettingsDto $retail = null,
        public ?NotificationGroupSettingsDto $scripts = null,
        public ?NotificationGroupSettingsDto $stock = null,
        public ?NotificationGroupSettingsDto $task = null,
        public ?NotificationGroupSettingsDto $mentions = null,
        public ?NotificationGroupSettingsDto $onlineStores = null,
        public ?NotificationGroupSettingsDto $followedEvents = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            customerOrder: self::group($data, 'customerOrder'),
            dataExchange: self::group($data, 'dataExchange'),
            invoice: self::group($data, 'invoice'),
            retail: self::group($data, 'retail'),
            scripts: self::group($data, 'scripts'),
            stock: self::group($data, 'stock'),
            task: self::group($data, 'task'),
            mentions: self::group($data, 'mentions'),
            onlineStores: self::group($data, 'onlineStores'),
            followedEvents: self::group($data, 'followedEvents'),
            additionalProperties: array_diff_key($data, array_flip([
                'customerOrder',
                'dataExchange',
                'invoice',
                'retail',
                'scripts',
                'stock',
                'task',
                'mentions',
                'onlineStores',
                'followedEvents',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'customerOrder' => $this->customerOrder?->toArray(),
            'dataExchange' => $this->dataExchange?->toArray(),
            'invoice' => $this->invoice?->toArray(),
            'retail' => $this->retail?->toArray(),
            'scripts' => $this->scripts?->toArray(),
            'stock' => $this->stock?->toArray(),
            'task' => $this->task?->toArray(),
            'mentions' => $this->mentions?->toArray(),
            'onlineStores' => $this->onlineStores?->toArray(),
            'followedEvents' => $this->followedEvents?->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    private static function group(array $data, string $key): ?NotificationGroupSettingsDto
    {
        return isset($data[$key]) && is_array($data[$key])
            ? NotificationGroupSettingsDto::fromArray($data[$key])
            : null;
    }
}
