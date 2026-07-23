<?php

declare(strict_types=1);

/**
 * Builds resources/remap-1.2/routes.php from the local Remap 1.2 OpenAPI repository.
 */

$root = dirname(__DIR__);
$specPath = $argv[1] ?? getenv('REMAP_OPENAPI_SPEC_PATH') ?: null;

if ($specPath === null || $specPath === false || $specPath === '') {
    fwrite(STDERR, "Usage: php bin/build-remap-route-manifest.php <path-to-api-remap-1.2-openapi-specification>\n");
    fwrite(STDERR, "Or set REMAP_OPENAPI_SPEC_PATH before running the command.\n");
    exit(1);
}

$openApiFile = rtrim((string) $specPath, '/').'/src/openapi.yaml';
$pathsRoot = rtrim((string) $specPath, '/').'/src/paths';
$targetFile = $root.'/resources/remap-1.2/routes.php';

if (! is_file($openApiFile) || ! is_dir($pathsRoot)) {
    fwrite(STDERR, "OpenAPI specification not found: {$specPath}\n");
    exit(1);
}

$pathRefs = openApiPathRefs($openApiFile);
$routes = [];

foreach ($pathRefs as $ref => $path) {
    $file = dirname($openApiFile).'/'.substr($ref, 2);

    foreach (operationsFromFile($file) as $operation) {
        $operationId = $operation['operationId'];
        $routes[$operationId] = array_merge($operation, [
            'path' => $path,
            'group' => groupFromRef($ref),
            'file' => substr($ref, 2),
            'path_params' => pathParams($path),
        ]);
    }
}

ksort($routes);

if (! is_dir(dirname($targetFile))) {
    mkdir(dirname($targetFile), 0777, true);
}

file_put_contents($targetFile, "<?php\n\n".
    "declare(strict_types=1);\n\n".
    "/**\n".
    " * Route manifest Remap 1.2, построенный из локальной OpenAPI-спецификации.\n".
    " *\n".
    " * Пересборка: php bin/build-remap-route-manifest.php [path-to-api-remap-1.2-openapi-specification]\n".
    " */\n".
    'return '.var_export($routes, true).";\n"
);

printf("Built %d routes into %s\n", count($routes), $targetFile);

/**
 * @return array<string, string>
 */
function openApiPathRefs(string $openApiFile): array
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
 * @return array<int, array<string, mixed>>
 */
function operationsFromFile(string $file): array
{
    if (! is_file($file)) {
        return [];
    }

    $content = str_replace("\r\n", "\n", (string) file_get_contents($file));
    $operations = [];

    if (preg_match_all('/^(get|post|put|patch|delete):\n(.*?)(?=^(?:get|post|put|patch|delete):\n|\z)/ms', $content, $matches, PREG_SET_ORDER) !== false) {
        foreach ($matches as $match) {
            $method = strtoupper($match[1]);
            $block = $match[2];

            if (preg_match('/^\s*operationId:\s*([A-Za-z0-9_]+)/m', $block, $operationIdMatch) !== 1) {
                continue;
            }

            $operations[] = [
                'operationId' => $operationIdMatch[1],
                'method' => $method,
                'query_params' => queryParams($block),
                'request_schema' => schemaAfter($block, 'requestBody:'),
                'response_schema' => schemaAfter($block, 'responses:'),
                'response_mode' => responseMode($block),
            ];
        }
    }

    return $operations;
}

function groupFromRef(string $ref): string
{
    $path = preg_replace('#^\./paths/#', '', $ref) ?? $ref;
    $parts = explode('/', $path);

    return "{$parts[0]}/{$parts[1]}";
}

/**
 * @return array<int, string>
 */
function pathParams(string $path): array
{
    preg_match_all('/\{([^}]+)}/', $path, $matches);

    return array_values(array_unique($matches[1] ?? []));
}

/**
 * @return array<int, string>
 */
function queryParams(string $block): array
{
    $params = [];
    $pathParamNames = ['id', 'entityId', 'positionId', 'componentId', 'metadataId'];
    $headerNames = ['AcceptHeader', 'AcceptEncoding', 'ContentTypeJson'];

    if (preg_match_all('~components/parameters\.yaml#/([A-Za-z0-9_]+)~', $block, $matches) !== false) {
        foreach ($matches[1] as $name) {
            if (! in_array($name, $pathParamNames, true) && ! in_array($name, $headerNames, true)) {
                $params[] = $name;
            }
        }
    }

    if (preg_match_all('/-\s+name:\s*([A-Za-z0-9_]+)\s*\n\s+in:\s*query/m', $block, $matches) !== false) {
        foreach ($matches[1] as $name) {
            $params[] = $name;
        }
    }

    sort($params);

    return array_values(array_unique($params));
}

function schemaAfter(string $block, string $marker): ?string
{
    $start = strpos($block, $marker);
    if ($start === false) {
        return null;
    }

    $part = substr($block, $start);
    if ($marker === 'requestBody:') {
        $end = strpos($part, "\n  responses:");
        $part = $end === false ? $part : substr($part, 0, $end);
    }

    if (preg_match('#components/schemas/([A-Za-z0-9_]+)#', $part, $matches) !== 1) {
        return null;
    }

    return $matches[1];
}

function responseMode(string $block): string
{
    if (str_contains($block, 'application/octet-stream')) {
        return 'binary';
    }

    if (preg_match('/^\s*responses:\s*$/m', $block) === 1 && preg_match('#components/schemas/[A-Za-z0-9_]+#', schemaSection($block)) !== 1) {
        return 'empty';
    }

    return 'json';
}

function schemaSection(string $block): string
{
    $start = strpos($block, 'responses:');

    return $start === false ? '' : substr($block, $start);
}
