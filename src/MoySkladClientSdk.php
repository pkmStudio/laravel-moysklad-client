<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient;

use PkmStudio\MoySkladClient\Api\BundlesApi;
use PkmStudio\MoySkladClient\Api\CountriesApi;
use PkmStudio\MoySkladClient\Api\CounterpartiesApi;
use PkmStudio\MoySkladClient\Api\CurrenciesApi;
use PkmStudio\MoySkladClient\Api\OrganizationsApi;
use PkmStudio\MoySkladClient\Api\ProductFoldersApi;
use PkmStudio\MoySkladClient\Api\ProductsApi;
use PkmStudio\MoySkladClient\Api\RegionsApi;
use PkmStudio\MoySkladClient\Api\StoresApi;
use PkmStudio\MoySkladClient\Api\UomsApi;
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
     * Возвращает SDK-style API для работы с группами товаров.
     */
    public function productFoldersApi(): ProductFoldersApi
    {
        return new ProductFoldersApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с комплектами.
     */
    public function bundlesApi(): BundlesApi
    {
        return new BundlesApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с валютами.
     */
    public function currenciesApi(): CurrenciesApi
    {
        return new CurrenciesApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с единицами измерения.
     */
    public function uomsApi(): UomsApi
    {
        return new UomsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы со странами.
     */
    public function countriesApi(): CountriesApi
    {
        return new CountriesApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с регионами.
     */
    public function regionsApi(): RegionsApi
    {
        return new RegionsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы со складами.
     */
    public function storesApi(): StoresApi
    {
        return new StoresApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с контрагентами.
     */
    public function counterpartiesApi(): CounterpartiesApi
    {
        return new CounterpartiesApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с юрлицами.
     */
    public function organizationsApi(): OrganizationsApi
    {
        return new OrganizationsApi($this->client);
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
