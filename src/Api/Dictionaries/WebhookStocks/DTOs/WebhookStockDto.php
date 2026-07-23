<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `WebhookStock` Remap 1.2.
 *
 * Хранит настройку вебхука на изменение остатков: тип остатков, тип отчета,
 * URL получателя, состояние и приложение-автора.
 */
final readonly class WebhookStockDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $authorApplication
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $stockType = null,
        public ?string $reportType = null,
        public ?string $url = null,
        public ?bool $enabled = null,
        public array $authorApplication = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: self::stringOrNull($data, 'id'),
            accountId: self::stringOrNull($data, 'accountId'),
            stockType: self::stringOrNull($data, 'stockType'),
            reportType: self::stringOrNull($data, 'reportType'),
            url: self::stringOrNull($data, 'url'),
            enabled: isset($data['enabled']) ? (bool) $data['enabled'] : null,
            authorApplication: isset($data['authorApplication']) && is_array($data['authorApplication'])
                ? $data['authorApplication']
                : [],
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'stockType',
                'reportType',
                'url',
                'enabled',
                'authorApplication',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'stockType' => $this->stockType,
            'reportType' => $this->reportType,
            'url' => $this->url,
            'enabled' => $this->enabled,
            'authorApplication' => $this->authorApplication,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function stringOrNull(array $data, string $key): ?string
    {
        return isset($data[$key]) ? (string) $data[$key] : null;
    }
}
