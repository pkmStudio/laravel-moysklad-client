<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient;

use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Endpoints\BundleEndpoint;
use PkmStudio\MoySkladClient\Endpoints\CounterpartyEndpoint;
use PkmStudio\MoySkladClient\Endpoints\CustomerOrderEndpoint;
use PkmStudio\MoySkladClient\Endpoints\ProductEndpoint;
use PkmStudio\MoySkladClient\Endpoints\ProductFolderEndpoint;

/**
 * Главный вход в пакет `pkmstudio/moysklad-client`.
 *
 * Отдаёт endpoint-объекты по отдельным сущностям JSON API МойСклад. Пакет намеренно не содержит
 * бизнес-ориентированных "Resource"-классов (upsert товара по своей модели, синхронизация
 * комплектов и т.п.) — это ответственность потребителя пакета (см. `plan-moysklad.md`).
 */
class MoySkladClientSdk
{
    public function __construct(
        private readonly MoySkladClientInterface $client,
    ) {}

    /**
     * Возвращает endpoint для работы с заказами покупателя.
     */
    public function customerOrders(): CustomerOrderEndpoint
    {
        return new CustomerOrderEndpoint($this->client);
    }

    /**
     * Возвращает endpoint для работы с товарами.
     */
    public function products(): ProductEndpoint
    {
        return new ProductEndpoint($this->client);
    }

    /**
     * Возвращает endpoint для работы с комплектами.
     */
    public function bundles(): BundleEndpoint
    {
        return new BundleEndpoint($this->client);
    }

    /**
     * Возвращает endpoint для работы с группами товаров.
     */
    public function productFolders(): ProductFolderEndpoint
    {
        return new ProductFolderEndpoint($this->client);
    }

    /**
     * Возвращает endpoint для работы с контрагентами.
     */
    public function counterparties(): CounterpartyEndpoint
    {
        return new CounterpartyEndpoint($this->client);
    }
}
