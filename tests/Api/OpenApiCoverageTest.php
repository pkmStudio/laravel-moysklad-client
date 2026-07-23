<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Dictionaries\BonusPrograms\BonusProgramsApi;
use PkmStudio\MoySkladClient\Dictionaries\Bundles\BundlesApi;
use PkmStudio\MoySkladClient\Dictionaries\Assortments\AssortmentsApi;
use PkmStudio\MoySkladClient\Dictionaries\Cashiers\CashiersApi;
use PkmStudio\MoySkladClient\Dictionaries\CompanySettings\CompanySettingsApi;
use PkmStudio\MoySkladClient\Dictionaries\Counterparties\CounterpartiesApi;
use PkmStudio\MoySkladClient\Dictionaries\Countries\CountriesApi;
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
        'dictionaries/currencies' => CurrenciesApi::class,
        'dictionaries/uoms' => UomsApi::class,
        'dictionaries/countries' => CountriesApi::class,
        'dictionaries/regions' => RegionsApi::class,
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
