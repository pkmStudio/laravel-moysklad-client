<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\DTOs\WebhookStockDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\DTOs\WebhookStockListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/webhookstocks`.
 */
interface WebhookStocksApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список вебхуков на изменение остатков.
     */
    public function getWebhookStocks(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): WebhookStockListDto;

    /**
     * Создает вебхук на изменение остатков.
     */
    public function createWebhookStock(WebhookStockDto $webhookStock, ?string $expand = null): WebhookStockDto;

    /**
     * Создает или обновляет вебхуки на изменение остатков пачкой.
     *
     * @param MoySkladDtoCollection<WebhookStockDto> $webhookStocks
     * @return MoySkladDtoCollection<WebhookStockDto>
     */
    public function createOrUpdateWebhookStocksBatch(
        MoySkladDtoCollection $webhookStocks,
        ?string $expand = null,
    ): MoySkladDtoCollection;

    /**
     * Получает вебхук на изменение остатков по ID.
     */
    public function getWebhookStockById(string $id, ?string $expand = null): WebhookStockDto;

    /**
     * Обновляет вебхук на изменение остатков по ID.
     */
    public function updateWebhookStock(
        string $id,
        WebhookStockDto $webhookStock,
        ?string $expand = null,
    ): WebhookStockDto;

    /**
     * Удаляет вебхук на изменение остатков по ID.
     */
    public function deleteWebhookStock(string $id): void;

    /**
     * Удаляет вебхуки на изменение остатков пачкой по meta-ссылкам.
     *
     * @param MoySkladDtoCollection<WebhookStockDto> $webhookStocks
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteWebhookStocksBatch(MoySkladDtoCollection $webhookStocks): MoySkladDtoCollection;
}
