<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\Contracts\WebhooksApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\DTOs\WebhookDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\DTOs\WebhookListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class WebhooksApi implements WebhooksApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список вебхуков.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/webhook` через Laravel transport.
     * 3. Возвращает ответ как `WebhookListDto` с коллекцией `WebhookDto` в `rows`.
     *
     * @return WebhookListDto
     */
    public function getWebhooks(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): WebhookListDto {
        return WebhookListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Webhook->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает вебхук.
     *
     * Шаги:
     * 1. Принимает `WebhookDto` с `url`, `entityType` и `action`.
     * 2. Выполняет `POST entity/webhook`.
     * 3. Возвращает созданный вебхук как `WebhookDto`.
     *
     * @return WebhookDto
     */
    public function createWebhook(WebhookDto $webhook, ?string $expand = null): WebhookDto
    {
        return WebhookDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Webhook->endpoint(),
            $webhook,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет вебхуки пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `WebhookDto`.
     * 2. Выполняет `POST entity/webhook/batch`.
     * 3. Возвращает результат как коллекцию `WebhookDto`.
     *
     * @param MoySkladDtoCollection<WebhookDto> $webhooks
     * @return MoySkladDtoCollection<WebhookDto>
     */
    public function createOrUpdateWebhooksBatch(MoySkladDtoCollection $webhooks, ?string $expand = null): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(WebhookDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Webhook->endpoint().'/batch',
            $webhooks,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает вебхук по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/webhook/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `WebhookDto`.
     *
     * @return WebhookDto
     */
    public function getWebhookById(string $id, ?string $expand = null): WebhookDto
    {
        return WebhookDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Webhook->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет вебхук по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/webhook/{id}`.
     * 2. Сериализует `WebhookDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `WebhookDto`.
     *
     * @return WebhookDto
     */
    public function updateWebhook(string $id, WebhookDto $webhook, ?string $expand = null): WebhookDto
    {
        return WebhookDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Webhook->endpoint()."/{$id}",
            $webhook,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет вебхук по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/webhook/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteWebhook(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Webhook->endpoint()."/{$id}"));
    }

    /**
     * Удаляет вебхуки пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых вебхуков.
     * 2. Выполняет `POST entity/webhook/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<WebhookDto> $webhooks
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteWebhooksBatch(MoySkladDtoCollection $webhooks): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Webhook->endpoint().'/delete',
            $webhooks,
        ))->array());
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    private function query(array $query): array
    {
        return array_filter(array_map(
            static fn (mixed $value): mixed => $value instanceof \Stringable ? (string) $value : $value,
            $query,
        ), static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}
