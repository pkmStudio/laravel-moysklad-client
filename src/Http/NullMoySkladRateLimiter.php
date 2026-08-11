<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use PkmStudio\MoySkladClient\Contracts\MoySkladRateLimiterInterface;

/**
 * Pass-through limiter для окружений без Redis.
 *
 * Не добавляет локальные distributed rate/concurrency ограничения, но оставляет
 * retry и proactive backoff транспортного слоя.
 */
class NullMoySkladRateLimiter implements MoySkladRateLimiterInterface
{
    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    public function run(callable $callback): mixed
    {
        return $callback();
    }
}

