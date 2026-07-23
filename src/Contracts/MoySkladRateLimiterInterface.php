<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Contracts;

/**
 * Контракт локального rate/concurrency limiter'а перед запросом в МойСклад.
 */
interface MoySkladRateLimiterInterface
{
    /**
     * Выполняет callback внутри ограничений клиента.
     *
     * @template T
     *
     * @param callable(): T $callback
     * @return T
     */
    public function run(callable $callback): mixed;
}
