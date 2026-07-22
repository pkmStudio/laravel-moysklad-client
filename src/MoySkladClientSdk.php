<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient;

use PkmStudio\MoySkladClient\Api\RemapApi;
use PkmStudio\MoySkladClient\Api\ProductsApi;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Endpoints\BundleEndpoint;
use PkmStudio\MoySkladClient\Endpoints\CounterpartyEndpoint;
use PkmStudio\MoySkladClient\Endpoints\CustomerOrderEndpoint;
use PkmStudio\MoySkladClient\Endpoints\ProductEndpoint;
use PkmStudio\MoySkladClient\Endpoints\ProductFolderEndpoint;
use PkmStudio\MoySkladClient\Generated\GeneratedEndpointAccessors;

/**
 * Главный вход в пакет `pkmstudio/moysklad-client`.
 *
 * Отдаёт endpoint-объекты по отдельным сущностям JSON API МойСклад. Пакет намеренно не содержит
 * бизнес-ориентированных "Resource"-классов (upsert товара по своей модели, синхронизация
 * комплектов и т.п.) — это ответственность потребителя пакета (см. `plan-moysklad.md`).
 */
class MoySkladClientSdk
{
    use GeneratedEndpointAccessors;

    public function __construct(
        private readonly MoySkladClientInterface $client,
    ) {}

    /**
     * Возвращает endpoint для работы с заказами покупателя.
     *
     * @deprecated Используйте SDK-style Api/* классы. Legacy Endpoints/* временно оставлены для совместимости.
     */
    public function customerOrders(): CustomerOrderEndpoint
    {
        return new CustomerOrderEndpoint($this->client);
    }

    /**
     * Возвращает endpoint для работы с товарами.
     *
     * @deprecated Используйте productsApi().
     */
    public function products(): ProductEndpoint
    {
        return new ProductEndpoint($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с товарами.
     */
    public function productsApi(): ProductsApi
    {
        return new ProductsApi($this->client);
    }

    /**
     * Возвращает универсальный API для всех маршрутов Remap 1.2 из OpenAPI-спецификации.
     */
    public function remapApi(): RemapApi
    {
        return new RemapApi($this->client);
    }

    /**
     * Возвращает endpoint для работы с комплектами.
     *
     * @deprecated Используйте SDK-style Api/* классы. Legacy Endpoints/* временно оставлены для совместимости.
     */
    public function bundles(): BundleEndpoint
    {
        return new BundleEndpoint($this->client);
    }

    /**
     * Возвращает endpoint для работы с группами товаров.
     *
     * @deprecated Используйте SDK-style Api/* классы. Legacy Endpoints/* временно оставлены для совместимости.
     */
    public function productFolders(): ProductFolderEndpoint
    {
        return new ProductFolderEndpoint($this->client);
    }

    /**
     * Возвращает endpoint для работы с контрагентами.
     *
     * @deprecated Используйте SDK-style Api/* классы. Legacy Endpoints/* временно оставлены для совместимости.
     */
    public function counterparties(): CounterpartyEndpoint
    {
        return new CounterpartyEndpoint($this->client);
    }
}
