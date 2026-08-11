<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient;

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
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Legacy\Endpoints\BundleEndpoint;
use PkmStudio\MoySkladClient\Legacy\Endpoints\CounterpartyEndpoint;
use PkmStudio\MoySkladClient\Legacy\Endpoints\CustomerOrderEndpoint;
use PkmStudio\MoySkladClient\Legacy\Endpoints\ProductEndpoint;
use PkmStudio\MoySkladClient\Legacy\Endpoints\ProductFolderEndpoint;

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
     * Возвращает SDK-style API для работы с бонусными операциями.
     */
    public function bonusTransactionsApi(): BonusTransactionsApi
    {
        return new BonusTransactionsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с валютами.
     */
    public function currenciesApi(): CurrenciesApi
    {
        return new CurrenciesApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы со скидками.
     */
    public function discountsApi(): DiscountsApi
    {
        return new DiscountsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с вебхуками.
     */
    public function webhooksApi(): WebhooksApi
    {
        return new WebhooksApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с вебхуками на изменение остатков.
     */
    public function webhookStocksApi(): WebhookStocksApi
    {
        return new WebhookStocksApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы со ставками НДС.
     */
    public function taxRatesApi(): TaxRatesApi
    {
        return new TaxRatesApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с каналами продаж.
     */
    public function salesChannelsApi(): SalesChannelsApi
    {
        return new SalesChannelsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы со статьями расходов.
     */
    public function expenseItemsApi(): ExpenseItemsApi
    {
        return new ExpenseItemsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с площадками для продаж.
     */
    public function salePlatformsApi(): SalePlatformsApi
    {
        return new SalePlatformsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для печати этикеток и ценников.
     */
    public function labelsApi(): LabelsApi
    {
        return new LabelsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с настройками уведомлений.
     */
    public function notificationsApi(): NotificationsApi
    {
        return new NotificationsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с настройками пользователя.
     */
    public function userSettingsApi(): UserSettingsApi
    {
        return new UserSettingsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с партиями.
     */
    public function consignmentsApi(): ConsignmentsApi
    {
        return new ConsignmentsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с договорами.
     */
    public function contractsApi(): ContractsApi
    {
        return new ContractsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с сотрудниками.
     */
    public function employeesApi(): EmployeesApi
    {
        return new EmployeesApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с группами техкарт.
     */
    public function processingPlanFoldersApi(): ProcessingPlanFoldersApi
    {
        return new ProcessingPlanFoldersApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с техкартами.
     */
    public function processingPlansApi(): ProcessingPlansApi
    {
        return new ProcessingPlansApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с техпроцессами.
     */
    public function processingProcessesApi(): ProcessingProcessesApi
    {
        return new ProcessingProcessesApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с этапами производства.
     */
    public function processingStagesApi(): ProcessingStagesApi
    {
        return new ProcessingStagesApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с проектами.
     */
    public function projectsApi(): ProjectsApi
    {
        return new ProjectsApi($this->client);
    }

    /**
     * Возвращает SDK-style API для работы с пользовательскими справочниками.
     */
    public function customEntitiesApi(): CustomEntitiesApi
    {
        return new CustomEntitiesApi($this->client);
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
     * Возвращает SDK-style API для работы с точками продаж.
     */
    public function retailStoresApi(): RetailStoresApi
    {
        return new RetailStoresApi($this->client);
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
     * Возвращает SDK-style API для работы с задачами.
     */
    public function tasksApi(): TasksApi
    {
        return new TasksApi($this->client);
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
