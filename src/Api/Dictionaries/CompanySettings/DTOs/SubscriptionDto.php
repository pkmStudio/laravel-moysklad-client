<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Subscription` Remap 1.2.
 *
 * Хранит подписку компании: роль пользователя, тариф, доступность изменения
 * подписки и дату окончания текущего тарифа в миллисекундах.
 */
final readonly class SubscriptionDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?string $role = null,
        public ?string $tariff = null,
        public ?bool $isSubscriptionChangeAvailable = null,
        public ?int $subscriptionEndDate = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            role: isset($data['role']) ? (string) $data['role'] : null,
            tariff: isset($data['tariff']) ? (string) $data['tariff'] : null,
            isSubscriptionChangeAvailable: isset($data['isSubscriptionChangeAvailable']) ? (bool) $data['isSubscriptionChangeAvailable'] : null,
            subscriptionEndDate: isset($data['subscriptionEndDate']) ? (int) $data['subscriptionEndDate'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'role',
                'tariff',
                'isSubscriptionChangeAvailable',
                'subscriptionEndDate',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'role' => $this->role,
            'tariff' => $this->tariff,
            'isSubscriptionChangeAvailable' => $this->isSubscriptionChangeAvailable,
            'subscriptionEndDate' => $this->subscriptionEndDate,
        ]), static fn (mixed $value): bool => $value !== null);
    }
}
