<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use Illuminate\Support\Facades\Log;
use PkmStudio\MoySkladClient\Contracts\MoySkladRateLimiterInterface;
use PkmStudio\MoySkladClient\Exceptions\MoySkladException;
use Throwable;

/**
 * Автоматический limiter: использует Redis, если он доступен, иначе работает как pass-through.
 *
 * Ошибки самого HTTP-запроса не проглатываются. Fallback включается только когда сбой произошел
 * до входа в callback, то есть на стороне Redis limiter'а.
 */
class AutoMoySkladRateLimiter implements MoySkladRateLimiterInterface
{
    private bool $fallbackWarningLogged = false;

    public function __construct(
        private readonly RedisMoySkladRateLimiter $redis = new RedisMoySkladRateLimiter,
        private readonly NullMoySkladRateLimiter $fallback = new NullMoySkladRateLimiter,
    ) {}

    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    public function run(callable $callback): mixed
    {
        if (! RedisMoySkladRateLimiter::isAvailable()) {
            return $this->fallback->run($callback);
        }

        $enteredCallback = false;

        try {
            return $this->redis->run(function () use ($callback, &$enteredCallback) {
                $enteredCallback = true;

                return $callback();
            });
        } catch (MoySkladException $e) {
            throw $e;
        } catch (Throwable $e) {
            if ($enteredCallback) {
                throw $e;
            }

            $this->logFallback($e);

            return $this->fallback->run($callback);
        }
    }

    private function logFallback(Throwable $exception): void
    {
        if ($this->fallbackWarningLogged) {
            return;
        }

        $this->fallbackWarningLogged = true;

        Log::warning('МойСклад: Redis rate limiter недоступен, используется pass-through limiter.', [
            'exception' => $exception::class,
            'message' => $exception->getMessage(),
        ]);
    }
}

