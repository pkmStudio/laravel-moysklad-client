<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\Contracts\WebhookStocksApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\DTOs\WebhookStockDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\DTOs\WebhookStockListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class WebhookStocksApi implements WebhookStocksApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список вебхуков на изменение остатков.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/webhookstock` через Laravel transport.
     * 3. Возвращает ответ как `WebhookStockListDto` с коллекцией `WebhookStockDto` в `rows`.
     *
     * @return WebhookStockListDto
     */
    public function getWebhookStocks(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): WebhookStockListDto {
        return WebhookStockListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::WebhookStock->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает вебхук на изменение остатков.
     *
     * Шаги:
     * 1. Принимает `WebhookStockDto` с `stockType`, `reportType` и `url`.
     * 2. Выполняет `POST entity/webhookstock`.
     * 3. Возвращает созданный вебхук как `WebhookStockDto`.
     *
     * @return WebhookStockDto
     */
    public function createWebhookStock(WebhookStockDto $webhookStock, ?string $expand = null): WebhookStockDto
    {
        return WebhookStockDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::WebhookStock->endpoint(),
            $webhookStock,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет вебхуки на изменение остатков пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `WebhookStockDto`.
     * 2. Выполняет `POST entity/webhookstock/batch`.
     * 3. Возвращает результат как коллекцию `WebhookStockDto`.
     *
     * @param MoySkladDtoCollection<WebhookStockDto> $webhookStocks
     * @return MoySkladDtoCollection<WebhookStockDto>
     */
    public function createOrUpdateWebhookStocksBatch(
        MoySkladDtoCollection $webhookStocks,
        ?string $expand = null,
    ): MoySkladDtoCollection {
        return MoySkladDtoCollection::fromBatchRows(WebhookStockDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::WebhookStock->endpoint().'/batch',
            $webhookStocks,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает вебхук на изменение остатков по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/webhookstock/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `WebhookStockDto`.
     *
     * @return WebhookStockDto
     */
    public function getWebhookStockById(string $id, ?string $expand = null): WebhookStockDto
    {
        return WebhookStockDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::WebhookStock->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет вебхук на изменение остатков по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/webhookstock/{id}`.
     * 2. Сериализует `WebhookStockDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `WebhookStockDto`.
     *
     * @return WebhookStockDto
     */
    public function updateWebhookStock(
        string $id,
        WebhookStockDto $webhookStock,
        ?string $expand = null,
    ): WebhookStockDto {
        return WebhookStockDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::WebhookStock->endpoint()."/{$id}",
            $webhookStock,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет вебхук на изменение остатков по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/webhookstock/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteWebhookStock(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::WebhookStock->endpoint()."/{$id}"));
    }

    /**
     * Удаляет вебхуки на изменение остатков пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых вебхуков.
     * 2. Выполняет `POST entity/webhookstock/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<WebhookStockDto> $webhookStocks
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteWebhookStocksBatch(MoySkladDtoCollection $webhookStocks): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::WebhookStock->endpoint().'/delete',
            $webhookStocks,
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
