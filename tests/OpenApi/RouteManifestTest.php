<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Contracts\MoySkladRouteRegistryInterface;

it('contains route metadata for known operations', function () {
    /** @var array<string, array<string, mixed>> $routes */
    $routes = require __DIR__.'/../../resources/remap-1.2/routes.php';

    expect($routes)->toHaveCount(1141)
        ->and($routes['getProducts']['method'])->toBe('GET')
        ->and($routes['getProducts']['path'])->toBe('/entity/product')
        ->and($routes['getProducts']['group'])->toBe('dictionaries/products')
        ->and($routes['getProducts']['query_params'])->toBe([
            'expand',
            'fields',
            'filter',
            'limit',
            'offset',
            'order',
            'search',
        ]);
});

it('matches the local OpenAPI specification when it is available', function () {
    $specPath = getenv('REMAP_OPENAPI_SPEC_PATH');

    if ($specPath === false || $specPath === '') {
        test()->markTestSkipped('Укажите REMAP_OPENAPI_SPEC_PATH для сверки с локальной OpenAPI-спецификацией Remap 1.2.');
    }

    if (! is_file($specPath.'/src/openapi.yaml')) {
        test()->markTestSkipped('Локальная OpenAPI-спецификация Remap 1.2 не найдена.');
    }

    /** @var array<string, array<string, mixed>> $routes */
    $routes = require __DIR__.'/../../resources/remap-1.2/routes.php';
    $openApiOperations = routeManifestOperationsFromOpenApi($specPath.'/src/openapi.yaml');

    expect(array_keys($routes))->toBe(array_keys($openApiOperations));

    foreach ($openApiOperations as $operationId => $operation) {
        expect($routes[$operationId]['method'])->toBe($operation['method'])
            ->and($routes[$operationId]['path'])->toBe($operation['path'])
            ->and($routes[$operationId]['group'])->toBe($operation['group']);
    }
});

it('exposes committed routes through the route registry', function () {
    $registry = $this->app->make(MoySkladRouteRegistryInterface::class);

    expect($registry->operation('getProducts'))->toMatchArray([
        'method' => 'GET',
        'path' => '/entity/product',
        'group' => 'dictionaries/products',
    ])
        ->and($registry->group('dictionaries/products'))->toHaveKey('getProducts');
});

/**
 * @return array<string, array{method: string, path: string, group: string}>
 */
function routeManifestOperationsFromOpenApi(string $openApiFile): array
{
    $operations = [];

    foreach (routeManifestPathRefs($openApiFile) as $ref => $path) {
        $file = dirname($openApiFile).'/'.substr($ref, 2);

        foreach (routeManifestOperationMethods($file) as $operationId => $method) {
            $operations[$operationId] = [
                'method' => $method,
                'path' => $path,
                'group' => routeManifestGroupFromRef($ref),
            ];
        }
    }

    ksort($operations);

    return $operations;
}

/**
 * @return array<string, string>
 */
function routeManifestPathRefs(string $openApiFile): array
{
    $refs = [];
    $currentPath = null;

    foreach (file($openApiFile, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
        if (preg_match('/^  (\/[^:]+):\s*$/', $line, $matches) === 1) {
            $currentPath = $matches[1];
            continue;
        }

        if ($currentPath !== null && preg_match('/^\s+\$ref:\s*[\'"](.+?)[\'"]\s*$/', $line, $matches) === 1) {
            $refs[$matches[1]] = $currentPath;
            $currentPath = null;
        }
    }

    return $refs;
}

/**
 * @return array<string, string>
 */
function routeManifestOperationMethods(string $file): array
{
    if (! is_file($file)) {
        return [];
    }

    $content = str_replace("\r\n", "\n", (string) file_get_contents($file));
    $operations = [];

    if (preg_match_all('/^(get|post|put|patch|delete):\n(.*?)(?=^(?:get|post|put|patch|delete):\n|\z)/ms', $content, $matches, PREG_SET_ORDER) !== false) {
        foreach ($matches as $match) {
            if (preg_match('/^\s*operationId:\s*([A-Za-z0-9_]+)/m', $match[2], $operationIdMatch) === 1) {
                $operations[$operationIdMatch[1]] = strtoupper($match[1]);
            }
        }
    }

    return $operations;
}

function routeManifestGroupFromRef(string $ref): string
{
    $path = preg_replace('#^\./paths/#', '', $ref) ?? $ref;
    $parts = explode('/', $path);

    return "{$parts[0]}/{$parts[1]}";
}
