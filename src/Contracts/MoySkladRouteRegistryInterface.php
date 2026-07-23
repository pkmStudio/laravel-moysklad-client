<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Contracts;

/**
 * Контракт доступа к manifest'у роутов Remap 1.2.
 */
interface MoySkladRouteRegistryInterface
{
    /**
     * Возвращает описание операции по `operationId`.
     *
     * @return array<string, mixed>|null
     */
    public function operation(string $operationId): ?array;

    /**
     * Возвращает все операции manifest'а, индексированные по `operationId`.
     *
     * @return array<string, array<string, mixed>>
     */
    public function all(): array;

    /**
     * Возвращает операции конкретной группы OpenAPI.
     *
     * @return array<string, array<string, mixed>>
     */
    public function group(string $group): array;
}
