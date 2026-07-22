<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Webhooks` из Remap 1.2.
 */
final readonly class WebhooksEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Массовое создание и обновление вебхуков.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhook/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/webhook/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Webhook`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createOrUpdateWebhooksBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createOrUpdateWebhooksBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать вебхук.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhook`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/webhook` через Laravel transport.
     * 5. Возвращает ответ как `WebhookDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Webhook`.
     * @param string|null $expand Query-параметр `expand`.
     * @return WebhookDto
     */
    public function createWebhook(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\WebhookDto
    {
        $response = $this->operation(
            'createWebhook',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\WebhookDto::class, $response);
    }

    /**
     * Удалить вебхук.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhook/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/webhook/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteWebhook(string $id): array
    {
        $response = $this->operation(
            'deleteWebhook',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление вебхуков.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhook/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/webhook/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Webhook`.
     * @return DeleteRowResultDto
     */
    public function deleteWebhooksBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteWebhooksBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить вебхук по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhook/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/webhook/{id}` через Laravel transport.
     * 4. Возвращает ответ как `WebhookDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return WebhookDto
     */
    public function getWebhookById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\WebhookDto
    {
        $response = $this->operation(
            'getWebhookById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\WebhookDto::class, $response);
    }

    /**
     * Получить список вебхуков.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhook`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/webhook` через Laravel transport.
     * 4. Возвращает ответ как `WebhookListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return WebhookListDto
     */
    public function getWebhooks(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\WebhookListDto
    {
        $response = $this->operation(
            'getWebhooks',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\WebhookListDto::class, $response);
    }

    /**
     * Изменить вебхук.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/webhook/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/webhook/{id}` через Laravel transport.
     * 5. Возвращает ответ как `WebhookDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Webhook`.
     * @param string|null $expand Query-параметр `expand`.
     * @return WebhookDto
     */
    public function updateWebhook(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\WebhookDto
    {
        $response = $this->operation(
            'updateWebhook',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\WebhookDto::class, $response);
    }

}
