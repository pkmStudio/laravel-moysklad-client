<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\DTOs\WebhookDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\DTOs\WebhookListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/webhooks`.
 */
interface WebhooksApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список вебхуков.
     */
    public function getWebhooks(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): WebhookListDto;

    /**
     * Создает вебхук.
     */
    public function createWebhook(WebhookDto $webhook, ?string $expand = null): WebhookDto;

    /**
     * Создает или обновляет вебхуки пачкой.
     *
     * @param MoySkladDtoCollection<WebhookDto> $webhooks
     * @return MoySkladDtoCollection<WebhookDto>
     */
    public function createOrUpdateWebhooksBatch(MoySkladDtoCollection $webhooks, ?string $expand = null): MoySkladDtoCollection;

    /**
     * Получает вебхук по ID.
     */
    public function getWebhookById(string $id, ?string $expand = null): WebhookDto;

    /**
     * Обновляет вебхук по ID.
     */
    public function updateWebhook(string $id, WebhookDto $webhook, ?string $expand = null): WebhookDto;

    /**
     * Удаляет вебхук по ID.
     */
    public function deleteWebhook(string $id): void;

    /**
     * Удаляет вебхуки пачкой по meta-ссылкам.
     *
     * @param MoySkladDtoCollection<WebhookDto> $webhooks
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteWebhooksBatch(MoySkladDtoCollection $webhooks): MoySkladDtoCollection;
}
