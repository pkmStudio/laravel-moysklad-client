<?php

declare(strict_types=1);

$docsRoot = $argv[1] ?? '/home/user/projects/api-remap-1.2-doc/md';
$targetRoot = $argv[2] ?? dirname(__DIR__).'/src/Filters/Generated';
$catalogTarget = $argv[3] ?? dirname(__DIR__).'/src/Generated/FilterCatalog.php';

if (! is_dir($docsRoot)) {
    fwrite(STDERR, "Docs root not found: {$docsRoot}\n");
    exit(1);
}

$filters = [];

foreach (['dictionaries', 'documents'] as $section) {
    foreach (glob($docsRoot.'/'.$section.'/*.md') ?: [] as $file) {
        $entity = entityNameFromFile($file);
        $fields = parseFilterFields($file);

        if ($fields !== []) {
            $filters[$entity] = $fields;
        }
    }
}

ksort($filters);

if (! is_dir($targetRoot)) {
    mkdir($targetRoot, 0777, true);
}

foreach ($filters as $entity => $fields) {
    generateFilterClass($targetRoot, $entity, $fields);
}

generateCatalog($catalogTarget, $filters);

printf("Generated %d filter classes into %s\n", count($filters), $targetRoot);

/**
 * @return array<string, array<int, string>>
 */
function parseFilterFields(string $file): array
{
    $fields = [];

    foreach (file($file, FILE_IGNORE_NEW_LINES) as $line) {
        if (! str_starts_with($line, '|')) {
            continue;
        }

        if (! str_contains($line, '**') || ! str_contains($line, '`')) {
            continue;
        }

        $columns = array_map('trim', explode('|', trim($line, '|')));

        if (count($columns) < 3) {
            continue;
        }

        if (! preg_match('/\*\*([^*]+)\*\*/', $columns[0], $fieldMatch)) {
            continue;
        }

        preg_match_all('/`([^`]+)`/', $columns[2], $operatorMatches);
        $operators = array_values(array_unique(array_filter(
            $operatorMatches[1],
            static fn (string $operator): bool => in_array($operator, ['=', '!=', '~', '~=', '=~', '<', '>', '<=', '>='], true),
        )));

        if ($operators === []) {
            continue;
        }

        $field = str_replace('\\_', '_', trim($fieldMatch[1]));
        $fields[$field] = $operators;
    }

    ksort($fields);

    return $fields;
}

/**
 * @param  array<string, array<int, string>>  $fields
 */
function generateFilterClass(string $targetRoot, string $entity, array $fields): void
{
    $class = filterClassBasename($entity);
    $methods = '';

    foreach ($fields as $field => $operators) {
        $methods .= filterMethods($field, $operators);
    }

    $contents = <<<PHP
<?php

declare(strict_types=1);

namespace PkmStudio\\MoySkladClient\\Filters\\Generated;

use PkmStudio\\MoySkladClient\\Filters\\AbstractEntityFilter;

/**
 * Фильтр сущности `{$entity}` из документации Remap 1.2.
 */
final readonly class {$class} extends AbstractEntityFilter
{{$methods}
}

PHP;

    file_put_contents($targetRoot.'/'.$class.'.php', $contents);
}

/**
 * @param  array<int, string>  $operators
 */
function filterMethods(string $field, array $operators): string
{
    $methods = '';

    $operatorMethods = [
        '=' => ['', 'eq', 'равен'],
        '!=' => ['Not', 'ne', 'не равен'],
        '~' => ['Contains', 'contains', 'содержит'],
        '~=' => ['StartsWith', 'startsWith', 'начинается с'],
        '=~' => ['EndsWith', 'endsWith', 'заканчивается на'],
        '>' => ['GreaterThan', 'gt', 'больше'],
        '>=' => ['GreaterOrEqual', 'gte', 'больше или равен'],
        '<' => ['LessThan', 'lt', 'меньше'],
        '<=' => ['LessOrEqual', 'lte', 'меньше или равен'],
    ];

    foreach ($operatorMethods as $operator => [$suffix, $baseMethod, $description]) {
        if (! in_array($operator, $operators, true)) {
            continue;
        }

        $method = safeMethodName($field).$suffix;
        $operatorList = implode('`, `', $operators);

        $methods .= <<<PHP

    /**
     * Добавляет условие `{$field}{$operator}...`.
     *
     * Шаги:
     * 1. Проверяет, что оператор `{$operator}` описан для поля `{$field}` в документации.
     * 2. Добавляет условие, где поле `{$field}` {$description} переданному значению.
     * 3. Возвращает новый immutable filter object.
     *
     * Доступные операторы поля: `{$operatorList}`.
     */
    public function {$method}(mixed \$value): self
    {
        return \$this->{$baseMethod}('{$field}', \$value);
    }
PHP;
    }

    return $methods;
}

/**
 * @param  array<string, array<string, array<int, string>>>  $filters
 */
function generateCatalog(string $target, array $filters): void
{
    if (! is_dir(dirname($target))) {
        mkdir(dirname($target), 0777, true);
    }

    $contents = <<<'PHP'
<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Generated;

/**
 * Сгенерированный каталог фильтруемых полей Remap 1.2.
 *
 * Источник: moysklad/api-remap-1.2-doc.
 * Перегенерация: php scripts/generate_filters.php
 */
final class FilterCatalog
{
    /**
     * @return array<string, array<string, array<int, string>>>
     */
    public static function fields(): array
    {
        return 
PHP;

    $contents .= var_export($filters, true).";\n";
    $contents .= <<<'PHP'
    }
}

PHP;

    file_put_contents($target, $contents);
}

function entityNameFromFile(string $file): string
{
    $name = basename($file, '.md');
    $name = ltrim($name, '_');

    return str_replace(' ', '', lcfirst(str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $name)))));
}

function filterClassBasename(string $entity): string
{
    return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $entity))).'Filter';
}

function safeMethodName(string $field): string
{
    $name = str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $field)));
    $name = lcfirst($name);

    return match ($name) {
        'and', 'class', 'function', 'readonly', 'match', 'fn', 'public', 'private', 'protected' => $name.'Value',
        default => $name,
    };
}
