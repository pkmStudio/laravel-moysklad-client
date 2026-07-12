<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Jobs\Middleware;

use Illuminate\Support\Facades\Log;
use PkmStudio\MoySkladClient\Exceptions\MoySkladApiDisabledException;
use Throwable;

/**
 * Middleware для джобов, использующих клиент МойСклад.
 *
 * Перехватывает {@see MoySkladApiDisabledException} (circuit breaker открыт) и возвращает job
 * в очередь с задержкой вместо того, чтобы бросать её в failed.
 *
 * ВАЖНО (перенесено из dan-center как есть): любой другой `Throwable` здесь только логируется,
 * не пробрасывается дальше — job считается обработанной, ретрая не будет и в failed_jobs запись
 * не попадёт. Осознанное решение по этому поведению (оставить/чинить на `$job->fail($e)`) — за
 * потребителем пакета; см. `plan-moysklad.md`, «Открытые вопросы», п.1.
 */
class MoySkladJobMiddleware
{
    public function handle(object $job, callable $next): void
    {
        try {
            $next($job);
        } catch (MoySkladApiDisabledException $e) {
            $job->release($e->retryAfter());
        } catch (Throwable $e) {
            Log::error('MoySkladJobMiddleware::handle() error: '.$e->getMessage());
        }
    }
}
