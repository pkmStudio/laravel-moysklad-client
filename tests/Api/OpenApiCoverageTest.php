<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\BonusProgramsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\BonusTransactionsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\BundlesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\AssortmentsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\CashiersApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\CompanySettingsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\ConsignmentsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\ContractsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\CounterpartiesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Countries\CountriesApi;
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

/**
 * @return array<string, class-string>
 */
function implementedOpenApiGroups(): array
{
    return [
        'dictionaries/assortments' => AssortmentsApi::class,
        'dictionaries/products' => ProductsApi::class,
        'dictionaries/productFolders' => ProductFoldersApi::class,
        'dictionaries/bundles' => BundlesApi::class,
        'dictionaries/bonusprograms' => BonusProgramsApi::class,
        'dictionaries/bonustransactions' => BonusTransactionsApi::class,
        'dictionaries/discounts' => DiscountsApi::class,
        'dictionaries/webhooks' => WebhooksApi::class,
        'dictionaries/webhookstocks' => WebhookStocksApi::class,
        'dictionaries/taxrates' => TaxRatesApi::class,
        'dictionaries/saleschannels' => SalesChannelsApi::class,
        'dictionaries/expenseitems' => ExpenseItemsApi::class,
        'dictionaries/saleplatforms' => SalePlatformsApi::class,
        'dictionaries/labels' => LabelsApi::class,
        'dictionaries/notifications' => NotificationsApi::class,
        'dictionaries/usersettings' => UserSettingsApi::class,
        'dictionaries/consignments' => ConsignmentsApi::class,
        'dictionaries/contracts' => ContractsApi::class,
        'dictionaries/employees' => EmployeesApi::class,
        'dictionaries/processingPlanFolders' => ProcessingPlanFoldersApi::class,
        'dictionaries/processingplans' => ProcessingPlansApi::class,
        'dictionaries/processingprocesses' => ProcessingProcessesApi::class,
        'dictionaries/processingstages' => ProcessingStagesApi::class,
        'dictionaries/projects' => ProjectsApi::class,
        'dictionaries/customentities' => CustomEntitiesApi::class,
        'dictionaries/currencies' => CurrenciesApi::class,
        'dictionaries/uoms' => UomsApi::class,
        'dictionaries/countries' => CountriesApi::class,
        'dictionaries/regions' => RegionsApi::class,
        'dictionaries/retailstores' => RetailStoresApi::class,
        'dictionaries/groups' => GroupsApi::class,
        'dictionaries/pricetypes' => PriceTypesApi::class,
        'dictionaries/companysettings' => CompanySettingsApi::class,
        'dictionaries/services' => ServicesApi::class,
        'dictionaries/variants' => VariantsApi::class,
        'dictionaries/things' => ThingsApi::class,
        'dictionaries/stores' => StoresApi::class,
        'dictionaries/cashiers' => CashiersApi::class,
        'dictionaries/counterparties' => CounterpartiesApi::class,
        'dictionaries/organizations' => OrganizationsApi::class,
        'dictionaries/tasks' => TasksApi::class,
    ];
}

it('covers every OpenAPI operationId for implemented groups', function () {
    $specPath = getenv('REMAP_OPENAPI_SPEC_PATH');

    if ($specPath === false || $specPath === '') {
        test()->markTestSkipped('Укажите REMAP_OPENAPI_SPEC_PATH для сверки покрытия с локальной OpenAPI-спецификацией Remap 1.2.');
    }

    $pathsPath = $specPath.'/src/paths';

    if (! is_dir($pathsPath)) {
        test()->markTestSkipped('Локальная OpenAPI-спецификация Remap 1.2 не найдена.');
    }

    foreach (implementedOpenApiGroups() as $groupPath => $apiClass) {
        $operationIds = operationIdsFromOpenApiGroup($pathsPath.'/'.$groupPath);
        $operationIds = operationIdsCoveredByAliases($groupPath, $operationIds);
        $publicMethods = publicApiMethods($apiClass);

        $missing = array_values(array_diff($operationIds, $publicMethods));

        expect($operationIds)->not->toBeEmpty();
        expect($missing)->toBeEmpty(sprintf(
            'Группа %s не покрыта методами %s: %s',
            $groupPath,
            $apiClass,
            implode(', ', $missing),
        ));
    }
});

/**
 * @return array<int, string>
 */
function operationIdsFromOpenApiGroup(string $groupPath): array
{
    if (! is_dir($groupPath)) {
        return [];
    }

    $operationIds = [];

    foreach (glob($groupPath.'/*.yaml') ?: [] as $file) {
        foreach (file($file, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
            if (preg_match('/^\s*operationId:\s*([A-Za-z0-9_]+)/', $line, $matches) === 1) {
                $operationIds[] = $matches[1];
            }
        }
    }

    sort($operationIds);

    return array_values(array_unique($operationIds));
}

/**
 * @param array<int, string> $operationIds
 * @return array<int, string>
 */
function operationIdsCoveredByAliases(string $groupPath, array $operationIds): array
{
    $aliases = [
        'dictionaries/stores' => [
            'getStoreMetadataAttribute' => 'getStoreMetadataAttributes',
        ],
    ];

    foreach ($aliases[$groupPath] ?? [] as $operationId => $sdkMethod) {
        $index = array_search($operationId, $operationIds, true);

        if ($index !== false) {
            $operationIds[$index] = $sdkMethod;
        }
    }

    sort($operationIds);

    return array_values(array_unique($operationIds));
}

/**
 * @param class-string $apiClass
 * @return array<int, string>
 */
function publicApiMethods(string $apiClass): array
{
    $methods = array_map(
        static fn (ReflectionMethod $method): string => $method->getName(),
        (new ReflectionClass($apiClass))->getMethods(ReflectionMethod::IS_PUBLIC),
    );

    $methods = array_filter(
        $methods,
        static fn (string $method): bool => $method !== '__construct',
    );

    sort($methods);

    return array_values(array_unique($methods));
}
