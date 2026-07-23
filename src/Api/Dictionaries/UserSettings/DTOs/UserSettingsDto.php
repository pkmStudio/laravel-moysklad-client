<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\UserSettings\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `UserSettings` Remap 1.2.
 *
 * Хранит настройки пользователя: стартовый экран, язык, правила печати, подпись писем,
 * автооткрытие отчетов и ссылки на значения по умолчанию для документов.
 */
final readonly class UserSettingsDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?bool $autoShowReports = null,
        public ?MetaDto $defaultCompany = null,
        public ?MetaDto $defaultCustomerCounterparty = null,
        public ?MetaDto $defaultPlace = null,
        public ?MetaDto $defaultProject = null,
        public ?MetaDto $defaultPurchaseCounterparty = null,
        public ?string $defaultScreen = null,
        public ?int $fieldsPerRow = null,
        public ?string $locale = null,
        public ?string $mailFooter = null,
        public ?string $printFormat = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: self::meta($data, 'meta'),
            autoShowReports: isset($data['autoShowReports']) ? (bool) $data['autoShowReports'] : null,
            defaultCompany: self::meta($data, 'defaultCompany'),
            defaultCustomerCounterparty: self::meta($data, 'defaultCustomerCounterparty'),
            defaultPlace: self::meta($data, 'defaultPlace'),
            defaultProject: self::meta($data, 'defaultProject'),
            defaultPurchaseCounterparty: self::meta($data, 'defaultPurchaseCounterparty'),
            defaultScreen: isset($data['defaultScreen']) ? (string) $data['defaultScreen'] : null,
            fieldsPerRow: isset($data['fieldsPerRow']) ? (int) $data['fieldsPerRow'] : null,
            locale: isset($data['locale']) ? (string) $data['locale'] : null,
            mailFooter: isset($data['mailFooter']) ? (string) $data['mailFooter'] : null,
            printFormat: isset($data['printFormat']) ? (string) $data['printFormat'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'autoShowReports',
                'defaultCompany',
                'defaultCustomerCounterparty',
                'defaultPlace',
                'defaultProject',
                'defaultPurchaseCounterparty',
                'defaultScreen',
                'fieldsPerRow',
                'locale',
                'mailFooter',
                'printFormat',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'autoShowReports' => $this->autoShowReports,
            'defaultCompany' => $this->defaultCompany?->toArray(),
            'defaultCustomerCounterparty' => $this->defaultCustomerCounterparty?->toArray(),
            'defaultPlace' => $this->defaultPlace?->toArray(),
            'defaultProject' => $this->defaultProject?->toArray(),
            'defaultPurchaseCounterparty' => $this->defaultPurchaseCounterparty?->toArray(),
            'defaultScreen' => $this->defaultScreen,
            'fieldsPerRow' => $this->fieldsPerRow,
            'locale' => $this->locale,
            'mailFooter' => $this->mailFooter,
            'printFormat' => $this->printFormat,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    private static function meta(array $data, string $key): ?MetaDto
    {
        return isset($data[$key]) && is_array($data[$key]) ? MetaDto::fromArray($data[$key]) : null;
    }
}
