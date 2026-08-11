<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Facade;

use Illuminate\Support\Facades\Facade;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\AssortmentsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\BonusProgramsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\BonusTransactionsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\BundlesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\CashiersApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\CompanySettingsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\ConsignmentsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\ContractsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Countries\CountriesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\CounterpartiesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\CurrenciesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\CustomEntitiesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DiscountsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Employees\EmployeesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\ExpenseItemsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Groups\GroupsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Labels\LabelsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\NotificationsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Organizations\OrganizationsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\PriceTypes\PriceTypesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders\ProcessingPlanFoldersApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\ProcessingPlansApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\ProcessingProcessesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\ProcessingStagesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders\ProductFoldersApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\ProductsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Projects\ProjectsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Regions\RegionsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\RetailStoresApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\SalePlatformsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\SalesChannelsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Services\ServicesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\StoresApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\TasksApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\TaxRatesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Things\ThingsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Uoms\UomsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\UserSettings\UserSettingsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\VariantsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\WebhookStocksApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\WebhooksApi;
use PkmStudio\MoySkladClient\Api\Documents\CashIns\CashInsApi;
use PkmStudio\MoySkladClient\Api\Documents\CashOuts\CashOutsApi;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\CommissionReportInsApi;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\CommissionReportOutsApi;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\CustomerOrdersApi;
use PkmStudio\MoySkladClient\Api\Documents\Demands\DemandsApi;
use PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\EmissionOrdersApi;
use PkmStudio\MoySkladClient\Api\Documents\Enters\EntersApi;
use PkmStudio\MoySkladClient\Api\Documents\FactureIns\FactureInsApi;
use PkmStudio\MoySkladClient\Api\Documents\FactureOuts\FactureOutsApi;
use PkmStudio\MoySkladClient\Api\Documents\InternalOrders\InternalOrdersApi;
use PkmStudio\MoySkladClient\Api\Documents\Inventories\InventoriesApi;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\InvoiceInsApi;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\InvoiceOutsApi;
use PkmStudio\MoySkladClient\Api\Documents\Losses\LossesApi;
use PkmStudio\MoySkladClient\Api\Documents\Moves\MovesApi;
use PkmStudio\MoySkladClient\Api\Documents\PaymentIns\PaymentInsApi;
use PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\PaymentOutsApi;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\PrepaymentReturnsApi;
use PkmStudio\MoySkladClient\Api\Documents\Prepayments\PrepaymentsApi;
use PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\ProcessingOrdersApi;
use PkmStudio\MoySkladClient\Api\Documents\Processings\ProcessingsApi;
use PkmStudio\MoySkladClient\Api\Documents\ProductionTasks\ProductionTasksApi;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseOrders\PurchaseOrdersApi;
use PkmStudio\MoySkladClient\Api\Documents\PurchaseReturns\PurchaseReturnsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailDemands\RetailDemandsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashIns\RetailDrawerCashInsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailDrawerCashOuts\RetailDrawerCashOutsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\RetailSalesReturnsApi;
use PkmStudio\MoySkladClient\Api\Documents\RetailShifts\RetailShiftsApi;
use PkmStudio\MoySkladClient\Api\Documents\SalesReturns\SalesReturnsApi;
use PkmStudio\MoySkladClient\Api\Documents\Supplies\SuppliesApi;
use PkmStudio\MoySkladClient\Legacy\Endpoints\BundleEndpoint;
use PkmStudio\MoySkladClient\Legacy\Endpoints\CounterpartyEndpoint;
use PkmStudio\MoySkladClient\Legacy\Endpoints\CustomerOrderEndpoint;
use PkmStudio\MoySkladClient\Legacy\Endpoints\ProductEndpoint;
use PkmStudio\MoySkladClient\Legacy\Endpoints\ProductFolderEndpoint;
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
 * @method static BonusTransactionsApi bonusTransactionsApi()
 * @method static CurrenciesApi currenciesApi()
 * @method static DiscountsApi discountsApi()
 * @method static WebhooksApi webhooksApi()
 * @method static WebhookStocksApi webhookStocksApi()
 * @method static TaxRatesApi taxRatesApi()
 * @method static SalesChannelsApi salesChannelsApi()
 * @method static ExpenseItemsApi expenseItemsApi()
 * @method static SalePlatformsApi salePlatformsApi()
 * @method static LabelsApi labelsApi()
 * @method static NotificationsApi notificationsApi()
 * @method static UserSettingsApi userSettingsApi()
 * @method static ConsignmentsApi consignmentsApi()
 * @method static ContractsApi contractsApi()
 * @method static EmployeesApi employeesApi()
 * @method static ProcessingPlanFoldersApi processingPlanFoldersApi()
 * @method static ProcessingPlansApi processingPlansApi()
 * @method static ProcessingProcessesApi processingProcessesApi()
 * @method static ProcessingStagesApi processingStagesApi()
 * @method static ProjectsApi projectsApi()
 * @method static CustomEntitiesApi customEntitiesApi()
 * @method static UomsApi uomsApi()
 * @method static CountriesApi countriesApi()
 * @method static RegionsApi regionsApi()
 * @method static RetailStoresApi retailStoresApi()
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
 * @method static TasksApi tasksApi()
 * @method static CashInsApi cashInsApi()
 * @method static CashOutsApi cashOutsApi()
 * @method static CommissionReportInsApi commissionReportInsApi()
 * @method static CommissionReportOutsApi commissionReportOutsApi()
 * @method static CustomerOrdersApi customerOrdersApi()
 * @method static DemandsApi demandsApi()
 * @method static EmissionOrdersApi emissionOrdersApi()
 * @method static EntersApi entersApi()
 * @method static FactureInsApi factureInsApi()
 * @method static FactureOutsApi factureOutsApi()
 * @method static InternalOrdersApi internalOrdersApi()
 * @method static InventoriesApi inventoriesApi()
 * @method static InvoiceInsApi invoiceInsApi()
 * @method static InvoiceOutsApi invoiceOutsApi()
 * @method static LossesApi lossesApi()
 * @method static MovesApi movesApi()
 * @method static PaymentInsApi paymentInsApi()
 * @method static PaymentOutsApi paymentOutsApi()
 * @method static PrepaymentReturnsApi prepaymentReturnsApi()
 * @method static PrepaymentsApi prepaymentsApi()
 * @method static ProcessingOrdersApi processingOrdersApi()
 * @method static ProcessingsApi processingsApi()
 * @method static ProductionTasksApi productionTasksApi()
 * @method static PurchaseOrdersApi purchaseOrdersApi()
 * @method static PurchaseReturnsApi purchaseReturnsApi()
 * @method static RetailDemandsApi retailDemandsApi()
 * @method static RetailDrawerCashInsApi retailDrawerCashInsApi()
 * @method static RetailDrawerCashOutsApi retailDrawerCashOutsApi()
 * @method static RetailSalesReturnsApi retailSalesReturnsApi()
 * @method static RetailShiftsApi retailShiftsApi()
 * @method static SalesReturnsApi salesReturnsApi()
 * @method static SuppliesApi suppliesApi()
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
