<?php

declare(strict_types=1);

$specRoot = $argv[1] ?? '/home/user/projects/api-remap-1.2-openapi-specification/src';
$target = $argv[2] ?? __DIR__.'/../src/Generated/OpenApiRouteCatalog.php';

$openapi = $specRoot.'/openapi.yaml';
$parametersFile = $specRoot.'/components/parameters.yaml';

if (! is_file($openapi)) {
    fwrite(STDERR, "OpenAPI file not found: {$openapi}\n");
    exit(1);
}

$routes = [];
$parameters = parseParameters($parametersFile);
$lines = file($openapi, FILE_IGNORE_NEW_LINES);
$count = count($lines);

for ($i = 0; $i < $count; $i++) {
    $line = $lines[$i];

    if (! preg_match('/^  (\/[^:]+):\s*$/', $line, $pathMatch)) {
        continue;
    }

    $path = $pathMatch[1];
    $ref = null;

    for ($j = $i + 1; $j < min($i + 8, $count); $j++) {
        if (preg_match('/^\s+\$ref:\s*[\'"]?(.+?)[\'"]?\s*$/', $lines[$j], $refMatch)) {
            $ref = $refMatch[1];
            break;
        }

        if (preg_match('/^  \//', $lines[$j])) {
            break;
        }
    }

    if ($ref === null) {
        continue;
    }

    $pathFile = realpath($specRoot.'/'.ltrim(str_replace('./', '', $ref), '/'));

    if ($pathFile === false || ! is_file($pathFile)) {
        fwrite(STDERR, "Path ref not found for {$path}: {$ref}\n");
        exit(1);
    }

    foreach (parsePathFile($pathFile, $parameters) as $method => $operation) {
        $operationId = $operation['operationId'] ?? null;

        if (! is_string($operationId) || $operationId === '') {
            continue;
        }

        $routes[$operationId] = [
            'operationId' => $operationId,
            'method' => strtoupper($method),
            'tag' => $operation['tag'],
            'path' => trim($path, '/'),
            'pathParameters' => pathParameters($path),
            'queryParameters' => $operation['queryParameters'],
            'hasBody' => $operation['hasBody'],
            'requestSchema' => $operation['requestSchema'],
            'responseSchema' => $operation['responseSchema'],
            'summary' => $operation['summary'],
            'source' => relativePath(dirname($openapi), $pathFile),
        ];
    }
}

ksort($routes);

$pathIndex = [];

foreach ($routes as $operationId => $route) {
    $pathIndex[$route['method'].' '.$route['path']] = $operationId;
}

ksort($pathIndex);

$contents = <<<'PHP'
<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Generated;

/**
 * Сгенерированный каталог маршрутов Remap 1.2.
 *
 * Источник: moysklad/api-remap-1.2-openapi-specification.
 * Перегенерация: php scripts/generate_openapi_routes.php
 */
final class OpenApiRouteCatalog
{
    /**
     * @return array<string, array{
 *     operationId: string,
 *     method: string,
 *     tag: string|null,
 *     path: string,
 *     pathParameters: array<int, string>,
 *     queryParameters: array<int, string>,
 *     hasBody: bool,
 *     requestSchema: string|null,
 *     responseSchema: string|null,
 *     summary: string|null,
 *     source: string
 * }>
     */
    public static function operations(): array
    {
        return 
PHP;

$contents .= var_export($routes, true).";\n";
$contents .= <<<'PHP'
    }

    /**
     * @return array<string, string>
     */
    public static function pathIndex(): array
    {
        return 
PHP;

$contents .= var_export($pathIndex, true).";\n";
$contents .= <<<'PHP'
    }
}
PHP;

if (! is_dir(dirname($target))) {
    mkdir(dirname($target), 0777, true);
}

file_put_contents($target, $contents);

printf("Generated %d operations into %s\n", count($routes), $target);

/**
 * @param  array<string, array{name: string, in: string}>  $parameters
 * @return array<string, array{operationId?: string, tag: string|null, queryParameters: array<int, string>, hasBody: bool, requestSchema: string|null, responseSchema: string|null, summary: string|null}>
 */
function parsePathFile(string $pathFile, array $parameters): array
{
    $operations = [];
    $lines = file($pathFile, FILE_IGNORE_NEW_LINES);
    $method = null;
    $methods = ['get', 'post', 'put', 'patch', 'delete'];
    $section = null;

    foreach ($lines as $line) {
        if (preg_match('/^('.implode('|', $methods).'):\s*$/', $line, $match)) {
            $method = $match[1];
            $section = null;
            $operations[$method] = [
                'tag' => null,
                'queryParameters' => [],
                'hasBody' => false,
                'requestSchema' => null,
                'responseSchema' => null,
                'summary' => null,
            ];
            continue;
        }

        if ($method === null) {
            continue;
        }

        if (preg_match('/^  operationId:\s*(.+?)\s*$/', $line, $match)) {
            $operations[$method]['operationId'] = trim($match[1], '"\'');
            continue;
        }

        if (preg_match('/^  tags:\s*$/', $line)) {
            $section = 'tags';
            continue;
        }

        if (preg_match('/^  parameters:\s*$/', $line)) {
            $section = 'parameters';
            continue;
        }

        if ($section === 'tags' && preg_match('/^\s+-\s*(.+?)\s*$/', $line, $match)) {
            $operations[$method]['tag'] = trim($match[1], '"\'');
            continue;
        }

        if (preg_match('/^  summary:\s*(.+?)\s*$/', $line, $match)) {
            $operations[$method]['summary'] = trim($match[1], '"\'');
            continue;
        }

        if (preg_match('/^\s+- \$ref:\s*[\'"]?.*components\/parameters\.yaml#\/([^\'"]+)[\'"]?\s*$/', $line, $match)) {
            $parameter = trim($match[1]);

            if (($parameters[$parameter]['in'] ?? null) === 'query') {
                $operations[$method]['queryParameters'][] = $parameters[$parameter]['name'];
            }
            continue;
        }

        if (preg_match('/^  requestBody:\s*$/', $line)) {
            $operations[$method]['hasBody'] = true;
            $section = 'request';
            continue;
        }

        if (preg_match('/^  responses:\s*$/', $line)) {
            $section = 'response';
            continue;
        }

        if (preg_match('/^\s+\$ref:\s*[\'"]?.*#\/components\/schemas\/([^\'"]+)[\'"]?\s*$/', $line, $match)) {
            if ($section === 'request' && $operations[$method]['requestSchema'] === null) {
                $operations[$method]['requestSchema'] = $match[1];
            }

            if ($section === 'response' && $operations[$method]['responseSchema'] === null) {
                $operations[$method]['responseSchema'] = $match[1];
            }
        }
    }

    foreach ($operations as &$operation) {
        $operation['queryParameters'] = array_values(array_unique($operation['queryParameters']));
    }

    return $operations;
}

/**
 * @return array<string, array{name: string, in: string}>
 */
function parseParameters(string $parametersFile): array
{
    if (! is_file($parametersFile)) {
        return [];
    }

    $parameters = [];
    $current = null;

    foreach (file($parametersFile, FILE_IGNORE_NEW_LINES) as $line) {
        if (preg_match('/^([A-Za-z0-9_]+):\s*$/', $line, $match)) {
            $current = $match[1];
            $parameters[$current] = ['name' => $current, 'in' => ''];
            continue;
        }

        if ($current === null) {
            continue;
        }

        if (preg_match('/^\s+name:\s*(.+?)\s*$/', $line, $match)) {
            $parameters[$current]['name'] = trim($match[1], '"\'');
            continue;
        }

        if (preg_match('/^\s+in:\s*(.+?)\s*$/', $line, $match)) {
            $parameters[$current]['in'] = trim($match[1], '"\'');
        }
    }

    return $parameters;
}

/**
 * @return array<int, string>
 */
function pathParameters(string $path): array
{
    preg_match_all('/\{([^}]+)\}/', $path, $matches);

    return $matches[1];
}

function relativePath(string $root, string $path): string
{
    $root = rtrim(realpath($root) ?: $root, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
    $path = realpath($path) ?: $path;

    if (str_starts_with($path, $root)) {
        return substr($path, strlen($root));
    }

    return $path;
}
