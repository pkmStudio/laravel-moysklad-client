<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use PkmStudio\MoySkladClient\Contracts\MoySkladCircuitBreakerInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladNotifierInterface;
use PkmStudio\MoySkladClient\Exceptions\MoySkladApiDisabledException;

/**
 * Управляет состоянием circuit breaker для клиента МойСклад.
 *
 * Два независимых предохранителя:
 *  - auth: открывается при 401, блокирует на `circuit.auth_ttl` секунд;
 *  - server: открывается после N ошибок 5xx подряд, блокирует на `circuit.server_ttl` секунд.
 */
class MoySkladCircuitBreaker implements MoySkladCircuitBreakerInterface
{
    private const CACHE_KEY_AUTH_CIRCUIT = 'moysklad-client.circuit.auth';

    private const CACHE_KEY_SERVER_CIRCUIT = 'moysklad-client.circuit.server';

    private const CACHE_KEY_SERVER_FAILURES = 'moysklad-client.circuit.server_failures';

    public function __construct(
        private readonly MoySkladNotifierInterface $notifier,
    ) {}

    /**
     * Проверяет оба предохранителя и блокирует выполнение при открытом circuit.
     *
     * @throws MoySkladApiDisabledException
     */
    public function guard(): void
    {
        if (Cache::has(self::CACHE_KEY_AUTH_CIRCUIT)) {
            throw new MoySkladApiDisabledException(
                'МойСклад: клиент отключён (невалидный токен). Дождитесь истечения блокировки или смените токен.',
                (int) config('moysklad-client.circuit.auth_ttl', 3600),
            );
        }

        if (Cache::has(self::CACHE_KEY_SERVER_CIRCUIT)) {
            throw new MoySkladApiDisabledException(
                'МойСклад: клиент отключён (сервер недоступен). Повторите позже.',
                (int) config('moysklad-client.circuit.server_ttl', 600),
            );
        }
    }

    /**
     * Открывает auth-предохранитель при получении 401.
     */
    public function openAuth(): void
    {
        $ttl = (int) config('moysklad-client.circuit.auth_ttl', 3600);

        Cache::put(self::CACHE_KEY_AUTH_CIRCUIT, true, $ttl);

        Log::critical('MoySkladClient: circuit breaker ОТКРЫТ (401 Unauthorized).', [
            'cache_key' => self::CACHE_KEY_AUTH_CIRCUIT,
            'ttl_sec' => $ttl,
        ]);

        $this->notifier->notify(
            "<b>МойСклад: АВТОРИЗАЦИЯ ПРОВАЛЕНА</b>\n".
            "Токен невалиден (401). Клиент отключён на <b>{$ttl} сек</b>.\n".
            'Проверьте `token` в конфиге.'
        );
    }

    /**
     * Открывает server-предохранитель после N ошибок 5xx подряд.
     */
    public function openServer(): void
    {
        $ttl = (int) config('moysklad-client.circuit.server_ttl', 600);
        $threshold = (int) config('moysklad-client.circuit.server_threshold', 5);

        Cache::put(self::CACHE_KEY_SERVER_CIRCUIT, true, $ttl);
        Cache::forget(self::CACHE_KEY_SERVER_FAILURES);

        Log::critical("MoySkladClient: circuit breaker ОТКРЫТ ({$threshold} ошибок 5xx подряд).", [
            'cache_key' => self::CACHE_KEY_SERVER_CIRCUIT,
            'ttl_sec' => $ttl,
        ]);

        $this->notifier->notify(
            "<b>МойСклад: СЕРВЕР НЕДОСТУПЕН</b>\n".
            "{$threshold} ошибок 5xx подряд. Клиент отключён на <b>{$ttl} сек</b>."
        );
    }

    /**
     * Увеличивает счётчик ошибок 5xx и возвращает текущее значение.
     *
     * `Cache::add` устанавливает ключ только если он не существует, `Cache::increment`
     * использует атомарный INCR — вместе они дают корректный счётчик даже при параллельных
     * воркерах.
     */
    public function recordServerFailure(): int
    {
        Cache::add(self::CACHE_KEY_SERVER_FAILURES, 0, now()->addHour());

        return (int) Cache::increment(self::CACHE_KEY_SERVER_FAILURES);
    }

    /**
     * Сбрасывает счётчик ошибок 5xx после успешного запроса.
     */
    public function recordSuccess(): void
    {
        Cache::forget(self::CACHE_KEY_SERVER_FAILURES);
    }
}
