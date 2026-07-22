<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `WebhookStocks` из Remap 1.2.
 */
final readonly class WebhookStocksEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Массово создать/обновить вебхуки на изменение остатков.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhookstock/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/webhookstock/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `WebhookStock`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createOrUpdateWebhookStocksBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createOrUpdateWebhookStocksBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать вебхук на изменение остатков.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhookstock`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/webhookstock` через Laravel transport.
     * 5. Возвращает ответ как `WebhookStockDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `WebhookStock`.
     * @param string|null $expand Query-параметр `expand`.
     * @return WebhookStockDto
     */
    public function createWebhookStock(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\WebhookStockDto
    {
        $response = $this->operation(
            'createWebhookStock',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\WebhookStockDto::class, $response);
    }

    /**
     * Удалить вебхук на изменение остатков.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhookstock/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/webhookstock/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteWebhookStock(string $id): array
    {
        $response = $this->operation(
            'deleteWebhookStock',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление вебхуков на изменение остатков.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhookstock/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/webhookstock/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `WebhookStock`.
     * @return DeleteRowResultDto
     */
    public function deleteWebhookStocksBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteWebhookStocksBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить вебхук на изменение остатков по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhookstock/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/webhookstock/{id}` через Laravel transport.
     * 4. Возвращает ответ как `WebhookStockDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return WebhookStockDto
     */
    public function getWebhookStockById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\WebhookStockDto
    {
        $response = $this->operation(
            'getWebhookStockById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\WebhookStockDto::class, $response);
    }

    /**
     * Получить список вебхуков на изменение остатков.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhookstock`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/webhookstock` через Laravel transport.
     * 4. Возвращает ответ как `WebhookStockListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return WebhookStockListDto
     */
    public function getWebhookStocks(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\WebhookStockListDto
    {
        $response = $this->operation(
            'getWebhookStocks',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\WebhookStockListDto::class, $response);
    }

    /**
     * Изменить вебхук на изменение остатков.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhookstock/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/webhookstock/{id}` через Laravel transport.
     * 5. Возвращает ответ как `WebhookStockDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `WebhookStock`.
     * @param string|null $expand Query-параметр `expand`.
     * @return WebhookStockDto
     */
    public function updateWebhookStock(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\WebhookStockDto
    {
        $response = $this->operation(
            'updateWebhookStock',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\WebhookStockDto::class, $response);
    }

}
