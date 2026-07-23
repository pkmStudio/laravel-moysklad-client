<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\OpenApi;

use PkmStudio\MoySkladClient\Contracts\MoySkladRouteRegistryInterface;

/**
 * Registry committed manifest'а маршрутов Remap 1.2.
 */
final class MoySkladRouteRegistry implements MoySkladRouteRegistryInterface
{
    /**
     * @param array<string, array<string, mixed>>|null $routes
     */
    public function __construct(
        private ?array $routes = null,
    ) {}

    /**
     * @return array<string, mixed>|null
     */
    public function operation(string $operationId): ?array
    {
        return $this->all()[$operationId] ?? null;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        return $this->routes ??= require __DIR__.'/../../resources/remap-1.2/routes.php';
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function group(string $group): array
    {
        return array_filter(
            $this->all(),
            static fn (array $route): bool => ($route['group'] ?? null) === $group,
        );
    }
}
