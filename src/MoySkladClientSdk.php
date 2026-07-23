<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient;

use PkmStudio\MoySkladClient\Dictionaries\Assortments\AssortmentsApi;
use PkmStudio\MoySkladClient\Dictionaries\BonusPrograms\BonusProgramsApi;
use PkmStudio\MoySkladClient\Dictionaries\Bundles\BundlesApi;
use PkmStudio\MoySkladClient\Dictionaries\Cashiers\CashiersApi;
use PkmStudio\MoySkladClient\Dictionaries\CompanySettings\CompanySettingsApi;
use PkmStudio\MoySkladClient\Dictionaries\Countries\CountriesApi;
use PkmStudio\MoySkladClient\Dictionaries\Counterparties\CounterpartiesApi;
use PkmStudio\MoySkladClient\Dictionaries\Currencies\CurrenciesApi;
use PkmStudio\MoySkladClient\Dictionaries\Groups\GroupsApi;
use PkmStudio\MoySkladClient\Dictionaries\Organizations\OrganizationsApi;
use PkmStudio\MoySkladClient\Dictionaries\PriceTypes\PriceTypesApi;
use PkmStudio\MoySkladClient\Dictionaries\ProductFolders\ProductFoldersApi;
use PkmStudio\MoySkladClient\Dictionaries\Products\ProductsApi;
use PkmStudio\MoySkladClient\Dictionaries\Regions\RegionsApi;
use PkmStudio\MoySkladClient\Dictionaries\Services\ServicesApi;
use PkmStudio\MoySkladClient\Dictionaries\Stores\StoresApi;
use PkmStudio\MoySkladClient\Dictionaries\Things\ThingsApi;
use PkmStudio\MoySkladClient\Dictionaries\Uoms\UomsApi;
use PkmStudio\MoySkladClient\Dictionaries\Variants\VariantsApi;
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
     * @deprecated Используйте DTO-first group API-классы. Legacy Endpoints/* временно оставлены для совместимости.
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
     * Возвращает SDK-style API для работы с ассортиментом.
     */
    public function assortmentsApi(): AssortmentsApi
    {
        return new AssortmentsApi($this->client);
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
     * Возвращает SDK-style API для работы с бонусными программами.
     */
    public function bonusProgramsApi(): BonusProgramsApi
    {
        return new BonusProgramsApi($this->client);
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
     * Возвращает SDK-style API для работы с отделами.
     */
    public function groupsApi(): GroupsApi
    {
        return new GroupsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с типами цен.
     */
    public function priceTypesApi(): PriceTypesApi
    {
        return new PriceTypesApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с настройками компании.
     */
    public function companySettingsApi(): CompanySettingsApi
    {
        return new CompanySettingsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с услугами.
     */
    public function servicesApi(): ServicesApi
    {
        return new ServicesApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с модификациями товаров.
     */
    public function variantsApi(): VariantsApi
    {
        return new VariantsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с серийными номерами.
     */
    public function thingsApi(): ThingsApi
    {
        return new ThingsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы со складами.
     */
    public function storesApi(): StoresApi
    {
        return new StoresApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с кассирами розничных точек.
     */
    public function cashiersApi(): CashiersApi
    {
        return new CashiersApi($this->client);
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
     * @deprecated Используйте DTO-first group API-классы. Legacy Endpoints/* временно оставлены для совместимости.
     */
    public function bundles(): BundleEndpoint
    {
        return new BundleEndpoint($this->client);
    }

    /**
     * Возвращает endpoint для работы с группами товаров.
     *
     * @deprecated Используйте DTO-first group API-классы. Legacy Endpoints/* временно оставлены для совместимости.
     */
    public function productFolders(): ProductFolderEndpoint
    {
        return new ProductFolderEndpoint($this->client);
    }

    /**
     * Возвращает endpoint для работы с контрагентами.
     *
     * @deprecated Используйте DTO-first group API-классы. Legacy Endpoints/* временно оставлены для совместимости.
     */
    public function counterparties(): CounterpartyEndpoint
    {
        return new CounterpartyEndpoint($this->client);
    }
}
