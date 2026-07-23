<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Facade;

use Illuminate\Support\Facades\Facade;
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
use PkmStudio\MoySkladClient\Endpoints\BundleEndpoint;
use PkmStudio\MoySkladClient\Endpoints\CounterpartyEndpoint;
use PkmStudio\MoySkladClient\Endpoints\CustomerOrderEndpoint;
use PkmStudio\MoySkladClient\Endpoints\ProductEndpoint;
use PkmStudio\MoySkladClient\Endpoints\ProductFolderEndpoint;
use PkmStudio\MoySkladClient\MoySkladClientSdk;

/**
 * Фасад для доступа к endpoint-объектам пакета `pkmstudio/moysklad-client`.
 *
 * Legacy accessors `products()`, `bundles()`, `productFolders()`, `counterparties()`
 * и `customerOrders()` временно оставлены для совместимости и помечены deprecated
 * в `MoySkladClientSdk`.
 *
 * @method static CustomerOrderEndpoint customerOrders()
 * @method static ProductsApi productsApi()
 * @method static AssortmentsApi assortmentsApi()
 * @method static ProductFoldersApi productFoldersApi()
 * @method static BundlesApi bundlesApi()
 * @method static BonusProgramsApi bonusProgramsApi()
 * @method static CurrenciesApi currenciesApi()
 * @method static UomsApi uomsApi()
 * @method static CountriesApi countriesApi()
 * @method static RegionsApi regionsApi()
 * @method static GroupsApi groupsApi()
 * @method static PriceTypesApi priceTypesApi()
 * @method static CompanySettingsApi companySettingsApi()
 * @method static ServicesApi servicesApi()
 * @method static VariantsApi variantsApi()
 * @method static ThingsApi thingsApi()
 * @method static StoresApi storesApi()
 * @method static CashiersApi cashiersApi()
 * @method static CounterpartiesApi counterpartiesApi()
 * @method static OrganizationsApi organizationsApi()
 * @method static ProductEndpoint products()
 * @method static BundleEndpoint bundles()
 * @method static ProductFolderEndpoint productFolders()
 * @method static CounterpartyEndpoint counterparties()
 *
 * @see MoySkladClientSdk
 */
class MoySkladClient extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return MoySkladClientSdk::class;
    }
}
