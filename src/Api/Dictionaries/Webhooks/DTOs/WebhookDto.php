<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Webhook` Remap 1.2.
 *
 * Хранит настройку вебхука: тип сущности, URL получателя, HTTP-метод,
 * состояние, отслеживаемое действие, режим diff и приложение-автора.
 */
final readonly class WebhookDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $authorApplication
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $entityType = null,
        public ?string $url = null,
        public ?string $method = null,
        public ?bool $enabled = null,
        public ?string $action = null,
        public ?string $diffType = null,
        public array $authorApplication = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: self::stringOrNull($data, 'id'),
            accountId: self::stringOrNull($data, 'accountId'),
            entityType: self::stringOrNull($data, 'entityType'),
            url: self::stringOrNull($data, 'url'),
            method: self::stringOrNull($data, 'method'),
            enabled: isset($data['enabled']) ? (bool) $data['enabled'] : null,
            action: self::stringOrNull($data, 'action'),
            diffType: self::stringOrNull($data, 'diffType'),
            authorApplication: isset($data['authorApplication']) && is_array($data['authorApplication'])
                ? $data['authorApplication']
                : [],
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'entityType',
                'url',
                'method',
                'enabled',
                'action',
                'diffType',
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
            'entityType' => $this->entityType,
            'url' => $this->url,
            'method' => $this->method,
            'enabled' => $this->enabled,
            'action' => $this->action,
            'diffType' => $this->diffType,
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
