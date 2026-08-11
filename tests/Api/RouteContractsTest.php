<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Stores\StoresApi;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

it('keeps every group api behind its public contract interface', function () {
    foreach (routeContractApiClasses() as $apiClass) {
        $interfaces = class_implements($apiClass);

        expect($interfaces)->toContain(MoySkladApiInterface::class);
    }
});

it('keeps batch delete manifest routes typed as collections or documented empty responses', function () {
    foreach (routeContractMethods() as $operationId => $case) {
        if (($case['route']['method'] ?? null) !== 'POST' || ! str_ends_with((string) $case['route']['path'], '/delete')) {
            continue;
        }

        $returnType = routeContractNamedType($case['method']->getReturnType());

        expect($returnType)->toBeIn([MoySkladDtoCollection::class, 'void'], $operationId);

        if ($returnType === MoySkladDtoCollection::class) {
            expect(routeContractHasCollectionParameter($case['method']))->toBeTrue($operationId);
        }
    }
});

it('keeps metadata state batch routes typed as DTO collections', function () {
    foreach (routeContractMethods() as $operationId => $case) {
        if (($case['route']['method'] ?? null) !== 'POST'
            || ! str_ends_with((string) $case['route']['path'], '/metadata/states/batch')
        ) {
            continue;
        }

        expect(routeContractNamedType($case['method']->getReturnType()))->toBe(MoySkladDtoCollection::class, $operationId);
        expect(routeContractHasCollectionParameter($case['method']))->toBeTrue($operationId);
    }
});

it('keeps file routes typed as Remap file DTOs', function () {
    foreach (routeContractMethods() as $operationId => $case) {
        $path = (string) $case['route']['path'];

        if (! str_contains($path, '/files')) {
            continue;
        }

        $returnType = routeContractNamedType($case['method']->getReturnType());

        if (preg_match('/^get[A-Za-z]+Files$/', $operationId) === 1) {
            expect($returnType)->toBe(FileListDto::class, $operationId);
        }

        if (preg_match('/^get[A-Za-z]+File$/', $operationId) === 1) {
            expect($returnType)->toBe(FileDto::class, $operationId);
        }

        if (preg_match('/^add[A-Za-z]+Files$/', $operationId) === 1) {
            expect($returnType)->toBe(MoySkladDtoCollection::class, $operationId);
            expect(routeContractHasCollectionParameter($case['method']))->toBeTrue($operationId);
        }

        if (preg_match('/^delete[A-Za-z]+File$/', $operationId) === 1) {
            expect($returnType)->toBe('void', $operationId);
        }
    }
});

it('keeps positions manifest routes typed as position DTOs and collections', function () {
    foreach (routeContractMethods() as $operationId => $case) {
        $path = (string) $case['route']['path'];

        if (! str_contains($path, '/positions')) {
            continue;
        }

        $returnType = routeContractNamedType($case['method']->getReturnType());

        if (preg_match('/^get[A-Za-z]+Positions$/', $operationId) === 1) {
            expect($returnType)->not->toBeNull($operationId);
            expect($returnType)->toEndWith('PositionListDto', $operationId);
        }

        if (preg_match('/^get[A-Za-z]+PositionById$/', $operationId) === 1) {
            expect($returnType)->not->toBeNull($operationId);
            expect($returnType)->toEndWith('PositionDto', $operationId);
        }

        if (preg_match('/^create[A-Za-z]+Position(?:s)?$/', $operationId) === 1 && ! str_ends_with($path, '/batch')) {
            expect($returnType)->not->toBeNull($operationId);
            expect($returnType)->toEndWith('PositionDto', $operationId);
        }

        if (preg_match('/^create[A-Za-z]+Positions(?:Batch)?$/', $operationId) === 1 && str_ends_with($path, '/batch')) {
            expect($returnType)->toBe(MoySkladDtoCollection::class, $operationId);
            expect(routeContractHasCollectionParameter($case['method']))->toBeTrue($operationId);
        }

        if (preg_match('/^delete[A-Za-z]+Positions(?:Batch)?$/', $operationId) === 1) {
            expect($returnType)->toBeIn([MoySkladDtoCollection::class, 'void'], $operationId);
            expect(routeContractHasCollectionParameter($case['method']))->toBeTrue($operationId);
        }
    }
});

it('documents the OpenAPI store metadata attribute by id response shape', function () {
    $method = new ReflectionMethod(StoresApi::class, 'getStoreMetadataAttributeById');

    expect(routeContractNamedType($method->getReturnType()))->toBe(AttributeMetaInfoListDto::class);
});

/**
 * @return array<class-string>
 */
function routeContractApiClasses(): array
{
    $classes = [];

    foreach (glob(__DIR__.'/../../src/Api/{Dictionaries,Documents}/*/*Api.php', GLOB_BRACE) ?: [] as $file) {
        $parts = explode('/', str_replace('\\', '/', $file));
        $section = $parts[count($parts) - 3];
        $group = basename(dirname($file));
        $class = "PkmStudio\\MoySkladClient\\Api\\{$section}\\{$group}\\{$group}Api";

        if (class_exists($class)) {
            $classes[] = $class;
        }
    }

    sort($classes);

    return $classes;
}

/**
 * @return array<string, array{route: array<string, mixed>, method: ReflectionMethod}>
 */
function routeContractMethods(): array
{
    static $methods = null;

    if ($methods !== null) {
        return $methods;
    }

    /** @var array<string, array<string, mixed>> $routes */
    $routes = require __DIR__.'/../../resources/remap-1.2/routes.php';
    $publicMethods = [];

    foreach (routeContractApiClasses() as $apiClass) {
        $reflection = new ReflectionClass($apiClass);

        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if ($method->class === $apiClass && ! $method->isConstructor()) {
                $publicMethods[$method->getName()] = $method;
            }
        }
    }

    $methods = [];

    foreach ($routes as $operationId => $route) {
        if (isset($publicMethods[$operationId])) {
            $methods[$operationId] = [
                'route' => $route,
                'method' => $publicMethods[$operationId],
            ];
        }
    }

    return $methods;
}

function routeContractNamedType(ReflectionType|null $type): ?string
{
    return $type instanceof ReflectionNamedType ? $type->getName() : null;
}

function routeContractHasCollectionParameter(ReflectionMethod $method): bool
{
    foreach ($method->getParameters() as $parameter) {
        if (routeContractNamedType($parameter->getType()) === MoySkladDtoCollection::class) {
            return true;
        }
    }

    return false;
}
