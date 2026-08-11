<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use Illuminate\Support\Facades\Redis;
use PkmStudio\MoySkladClient\Contracts\MoySkladRateLimiterInterface;
use PkmStudio\MoySkladClient\Exceptions\MoySkladException;

/**
 * Redis-backed локальные ограничения перед отправкой запроса в МойСклад.
 *
 * Rate limit защищает общий темп запросов, а Redis funnel ограничивает именно количество
 * одновременно выполняющихся HTTP-вызовов.
 */
class RedisMoySkladRateLimiter implements MoySkladRateLimiterInterface
{
    public static function isAvailable(): bool
    {
        return class_exists(Redis::class)
            && class_exists(\Illuminate\Redis\RedisManager::class);
    }

    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    public function run(callable $callback): mixed
    {
        $this->ensureAvailable();

        return $this->runAccountRateLimit(
            fn () => $this->runAccountConcurrency(
                fn () => $this->runUserConcurrency($callback)
            )
        );
    }

    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    private function runAccountRateLimit(callable $callback): mixed
    {
        $requests = (int) config('moysklad-client.rate_limit.redis_requests', 45);
        $window = (int) config('moysklad-client.rate_limit.redis_window', 3);
        $blockSeconds = (int) config('moysklad-client.rate_limit.block_seconds', 5);

        if ($requests <= 0 || $window <= 0) {
            return $callback();
        }

        return Redis::throttle($this->key('rate'))
            ->allow($requests)
            ->every($window)
            ->block($blockSeconds)
            ->then(
                $callback,
                fn () => throw new MoySkladException(
                    "МойСклад: локальный rate-limit превышен (Redis throttle {$requests} req/{$window}s)."
                ),
            );
    }

    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    private function runAccountConcurrency(callable $callback): mixed
    {
        $limit = (int) config('moysklad-client.rate_limit.account_concurrency', 20);

        return $this->runFunnel('account_concurrency', $limit, $callback);
    }

    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    private function runUserConcurrency(callable $callback): mixed
    {
        $limit = (int) config('moysklad-client.rate_limit.user_concurrency', 5);

        return $this->runFunnel('user_concurrency:'.$this->tokenHash(), $limit, $callback);
    }

    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    private function runFunnel(string $name, int $limit, callable $callback): mixed
    {
        if ($limit <= 0) {
            return $callback();
        }

        $blockSeconds = (int) config('moysklad-client.rate_limit.block_seconds', 5);

        return Redis::funnel($this->key($name))
            ->limit($limit)
            ->block($blockSeconds)
            ->then(
                $callback,
                fn () => throw new MoySkladException(
                    "МойСклад: локальный concurrency-limit превышен (Redis funnel {$name}, limit {$limit})."
                ),
            );
    }

    private function ensureAvailable(): void
    {
        if (self::isAvailable()) {
            return;
        }

        throw new MoySkladException(
            'МойСклад: Redis rate limiter требует пакет illuminate/redis. '
            .'Установите illuminate/redis или задайте MOYSKLAD_RATE_LIMIT_DRIVER=none.'
        );
    }

    private function key(string $name): string
    {
        $prefix = (string) config('moysklad-client.rate_limit.redis_key', 'moysklad-client');

        return "{$prefix}.{$name}";
    }

    private function tokenHash(): string
    {
        $token = (string) config('moysklad-client.token', '');

        return substr(hash('sha256', $token), 0, 16);
    }
}

