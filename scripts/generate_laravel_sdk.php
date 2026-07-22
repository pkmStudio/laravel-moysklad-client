<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Generated\OpenApiRouteCatalog;

$packageRoot = dirname(__DIR__);
$phpSdkModels = $argv[1] ?? '/home/user/projects/php-remap-1.2-sdk/lib/Model';

require_once $packageRoot.'/src/Generated/OpenApiRouteCatalog.php';

$operations = OpenApiRouteCatalog::operations();
$schemas = collectSchemas($operations, $phpSdkModels);

generateDtos($packageRoot, $schemas);
generateEndpoints($packageRoot, $operations);
generateAccessors($packageRoot, $operations);

printf(
    "Generated %d DTOs and %d endpoint groups\n",
    count($schemas),
    count(groupOperationsByTag($operations)),
);

/**
 * @param  array<string, array<string, mixed>>  $operations
 * @return array<int, string>
 */
function collectSchemas(array $operations, string $phpSdkModels): array
{
    $schemas = [];

    if (is_dir($phpSdkModels)) {
        foreach (glob($phpSdkModels.'/*.php') ?: [] as $file) {
            $name = basename($file, '.php');

            if (! in_array($name, ['ModelInterface'], true)) {
                $schemas[$name] = $name;
            }
        }
    }

    foreach ($operations as $operation) {
        foreach (['requestSchema', 'responseSchema'] as $key) {
            if (is_string($operation[$key] ?? null) && $operation[$key] !== '') {
                $schemas[$operation[$key]] = $operation[$key];
            }
        }
    }

    ksort($schemas);

    return array_values($schemas);
}

/**
 * @param  array<int, string>  $schemas
 */
function generateDtos(string $packageRoot, array $schemas): void
{
    $targetDir = $packageRoot.'/src/DTOs/Generated';

    if (! is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    foreach ($schemas as $schema) {
        $class = dtoClassBasename($schema);
        $target = $targetDir.'/'.$class.'.php';
        $contents = <<<PHP
<?php

declare(strict_types=1);

namespace PkmStudio\\MoySkladClient\\DTOs\\Generated;

/**
 * DTO схемы `{$schema}` из Remap 1.2.
 */
final readonly class {$class} extends AbstractGeneratedDto
{
    public const string SCHEMA = '{$schema}';
}

PHP;

        file_put_contents($target, $contents);
    }
}

/**
 * @param  array<string, array<string, mixed>>  $operations
 */
function generateEndpoints(string $packageRoot, array $operations): void
{
    $targetDir = $packageRoot.'/src/Endpoints/Generated';

    if (! is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    foreach (groupOperationsByTag($operations) as $tag => $tagOperations) {
        $class = endpointClassBasename($tag);
        $methods = '';

        foreach ($tagOperations as $operation) {
            $methods .= "\n".endpointMethod($operation)."\n";
        }

        $contents = <<<PHP
<?php

declare(strict_types=1);

namespace PkmStudio\\MoySkladClient\\Endpoints\\Generated;

use PkmStudio\\MoySkladClient\\Contracts\\MoySkladDtoInterface;
use PkmStudio\\MoySkladClient\\DTOs\\MoySkladDtoCollection;
use PkmStudio\\MoySkladClient\\Filters\\MoySkladFilter;

/**
 * Endpoint группы `{$tag}` из Remap 1.2.
 */
final readonly class {$class} extends AbstractGeneratedEndpoint
{{$methods}
}

PHP;

        file_put_contents($targetDir.'/'.$class.'.php', $contents);
    }
}

/**
 * @param  array<string, array<string, mixed>>  $operations
 */
function generateAccessors(string $packageRoot, array $operations): void
{
    $methods = '';

    foreach (array_keys(groupOperationsByTag($operations)) as $tag) {
        $class = endpointClassBasename($tag);
        $method = lcfirst($class);

        $methods .= <<<PHP

    public function {$method}(): \\PkmStudio\\MoySkladClient\\Endpoints\\Generated\\{$class}
    {
        return new \\PkmStudio\\MoySkladClient\\Endpoints\\Generated\\{$class}(\$this->client);
    }

PHP;
    }

    $contents = <<<PHP
<?php

declare(strict_types=1);

namespace PkmStudio\\MoySkladClient\\Generated;

/**
 * Сгенерированные accessors для Laravel-friendly endpoint-классов Remap 1.2.
 */
trait GeneratedEndpointAccessors
{{$methods}
}

PHP;

    file_put_contents($packageRoot.'/src/Generated/GeneratedEndpointAccessors.php', $contents);
}

/**
 * @param  array<string, array<string, mixed>>  $operations
 * @return array<string, array<int, array<string, mixed>>>
 */
function groupOperationsByTag(array $operations): array
{
    $groups = [];

    foreach ($operations as $operation) {
        $tag = is_string($operation['tag'] ?? null) && $operation['tag'] !== ''
            ? $operation['tag']
            : 'Remap';

        $groups[$tag][] = $operation;
    }

    ksort($groups);

    foreach ($groups as &$group) {
        usort($group, static fn (array $a, array $b): int => $a['operationId'] <=> $b['operationId']);
    }

    return $groups;
}

/**
 * @param  array<string, mixed>  $operation
 */
function endpointMethod(array $operation): string
{
    $operationId = $operation['operationId'];
    $methodName = safeMethodName($operationId);
    $parameters = methodParameters($operation);
    $pathArray = arrayExport(pathArgumentMap($operation));
    $queryArray = arrayExport(queryArgumentMap($operation));
    $payloadArgument = $operation['hasBody'] ? '$payload' : 'null';
    $summary = rtrim((string) ($operation['summary'] ?: "Выполняет {$operationId}"), '.').'.';
    $route = $operation['method'].' '.$operation['path'];
    $queryDoc = $operation['queryParameters'] === []
        ? 'не передает query-параметры'
        : 'собирает query-параметры: `'.implode('`, `', $operation['queryParameters']).'`';

    $returnSchema = $operation['responseSchema'];

    if (is_string($returnSchema) && $returnSchema !== '') {
        $returnClass = '\\PkmStudio\\MoySkladClient\\DTOs\\Generated\\'.dtoClassBasename($returnSchema);
        $returnType = $returnClass;
        $returnDoc = classBasename($returnClass);
        $returnStatement = "return \$this->dto({$returnClass}::class, \$response);";
        $returnStep = "Возвращает ответ как `{$returnDoc}`.";
    } else {
        $returnType = 'array';
        $returnDoc = 'array<string, mixed>';
        $returnStatement = 'return $response;';
        $returnStep = 'Возвращает JSON-ответ как массив.';
    }

    $payloadDoc = $operation['hasBody']
        ? "\n     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру."
        : '';
    $executeStepNumber = $operation['hasBody'] ? 4 : 3;
    $returnStepNumber = $operation['hasBody'] ? 5 : 4;
    $paramDocs = parameterDocs($operation);

    return <<<PHP
    /**
     * {$summary}
     *
     * Шаги:
     * 1. Подставляет path-параметры в `{$operation['path']}`.
     * 2. {$queryDoc}.{$payloadDoc}
     * {$executeStepNumber}. Выполняет `{$route}` через Laravel transport.
     * {$returnStepNumber}. {$returnStep}
     *
{$paramDocs}     * @return {$returnDoc}
     */
    public function {$methodName}({$parameters}): {$returnType}
    {
        \$response = \$this->operation(
            '{$operationId}',
            path: {$pathArray},
            query: {$queryArray},
            payload: {$payloadArgument},
        );

        {$returnStatement}
    }
PHP;
}

/**
 * @param  array<string, mixed>  $operation
 */
function methodParameters(array $operation): string
{
    $parameters = [];

    foreach ($operation['pathParameters'] as $parameter) {
        $parameters[] = 'string $'.safeVariableName($parameter);
    }

    if ($operation['hasBody']) {
        $parameters[] = 'array|MoySkladDtoInterface|MoySkladDtoCollection $payload';
    }

    foreach ($operation['queryParameters'] as $parameter) {
        $variable = safeVariableName($parameter);

        $parameters[] = match ($parameter) {
            'limit' => 'int $limit = 1000',
            'offset' => 'int $offset = 0',
            'filter' => 'string|MoySkladFilter|null $filter = null',
            default => '?string $'.$variable.' = null',
        };
    }

    return implode(', ', $parameters);
}

/**
 * @param  array<string, mixed>  $operation
 * @return array<string, string>
 */
function pathArgumentMap(array $operation): array
{
    $arguments = [];

    foreach ($operation['pathParameters'] as $parameter) {
        $arguments[$parameter] = '$'.safeVariableName($parameter);
    }

    return $arguments;
}

/**
 * @param  array<string, mixed>  $operation
 * @return array<string, string>
 */
function queryArgumentMap(array $operation): array
{
    $arguments = [];

    foreach ($operation['queryParameters'] as $parameter) {
        $arguments[$parameter] = '$'.safeVariableName($parameter);
    }

    return $arguments;
}

/**
 * @param  array<string, mixed>  $operation
 */
function parameterDocs(array $operation): string
{
    $lines = '';

    foreach ($operation['pathParameters'] as $parameter) {
        $lines .= '     * @param string $'.safeVariableName($parameter)." Path-параметр `{$parameter}`.\n";
    }

    if ($operation['hasBody']) {
        $schema = $operation['requestSchema'] ?: 'payload';
        $lines .= "     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection \$payload Payload схемы `{$schema}`.\n";
    }

    foreach ($operation['queryParameters'] as $parameter) {
        $type = match ($parameter) {
            'limit', 'offset' => 'int',
            'filter' => 'string|MoySkladFilter|null',
            default => 'string|null',
        };

        $lines .= '     * @param '.$type.' $'.safeVariableName($parameter)." Query-параметр `{$parameter}`.\n";
    }

    return $lines;
}

/**
 * @param  array<string, string>  $arguments
 */
function arrayExport(array $arguments): string
{
    if ($arguments === []) {
        return '[]';
    }

    $items = [];

    foreach ($arguments as $key => $variable) {
        $items[] = "'{$key}' => {$variable}";
    }

    return '['.implode(', ', $items).']';
}

function endpointClassBasename(string $tag): string
{
    return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $tag))).'Endpoint';
}

function dtoClassBasename(string $schema): string
{
    return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $schema))).'Dto';
}

function classBasename(string $class): string
{
    $parts = explode('\\', $class);

    return end($parts) ?: $class;
}

function safeMethodName(string $operationId): string
{
    return safeVariableName($operationId);
}

function safeVariableName(string $name): string
{
    $name = preg_replace('/[^A-Za-z0-9_]/', '_', $name) ?: $name;
    $name = lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $name))));

    return match ($name) {
        'class', 'function', 'readonly', 'match', 'fn', 'public', 'private', 'protected' => $name.'Value',
        default => $name,
    };
}
