<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\BundlesApi;
use PkmStudio\MoySkladClient\Api\CounterpartiesApi;
use PkmStudio\MoySkladClient\Api\CountriesApi;
use PkmStudio\MoySkladClient\Api\CurrenciesApi;
use PkmStudio\MoySkladClient\Api\OrganizationsApi;
use PkmStudio\MoySkladClient\Api\ProductFoldersApi;
use PkmStudio\MoySkladClient\Api\ProductsApi;
use PkmStudio\MoySkladClient\Api\RegionsApi;
use PkmStudio\MoySkladClient\Api\StoresApi;
use PkmStudio\MoySkladClient\Api\UomsApi;

/**
 * @return array<string, class-string>
 */
function implementedOpenApiGroups(): array
{
    return [
        'dictionaries/products' => ProductsApi::class,
        'dictionaries/productFolders' => ProductFoldersApi::class,
        'dictionaries/bundles' => BundlesApi::class,
        'dictionaries/currencies' => CurrenciesApi::class,
        'dictionaries/uoms' => UomsApi::class,
        'dictionaries/countries' => CountriesApi::class,
        'dictionaries/regions' => RegionsApi::class,
        'dictionaries/stores' => StoresApi::class,
        'dictionaries/counterparties' => CounterpartiesApi::class,
        'dictionaries/organizations' => OrganizationsApi::class,
    ];
}

it('covers every OpenAPI operationId for implemented groups', function () {
    $specPath = getenv('REMAP_OPENAPI_SPEC_PATH') ?: '/home/user/projects/api-remap-1.2-openapi-specification';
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
