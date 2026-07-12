<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Events\MoySkladRequestFailed;
use PkmStudio\MoySkladClient\Events\MoySkladRequestSucceeded;
use PkmStudio\MoySkladClient\Exceptions\MoySkladApiDisabledException;
use PkmStudio\MoySkladClient\Exceptions\MoySkladException;
use PkmStudio\MoySkladClient\Traits\HidesTokensInLogs;

/**
 * Транспортный слой для МойСклад JSON API v1.2.
 *
 * Ответственности:
 *  - Bearer-авторизация и обязательный gzip;
 *  - retry при 429 / 1073 / 5xx с паузами через usleep;
 *  - превентивное торможение по X-RateLimit-Remaining;
 *  - защита от параллельных запросов нескольких воркеров через Redis::throttle;
 *  - безопасное логирование (токен маскируется);
 *  - оповещение об исходе через {@see MoySkladRequestSucceeded}/{@see MoySkladRequestFailed}
 *    (без слушателей по умолчанию — точка расширения для потребителя пакета).
 *
 * ВАЖНО: usleep используется для ретраев — не вызывать этот клиент напрямую из web-запросов.
 * Rate-limit защита требует настроенное Redis-соединение (см. `config/moysklad-client.php`).
 */
class MoySkladHttpClient implements MoySkladClientInterface
{
    use HidesTokensInLogs;

    /** МойСклад-код ошибки "превышен лимит параллельных запросов". */
    private const MS_ERROR_PARALLEL_LIMIT = 1073;

    public function __construct(
        private readonly MoySkladCircuitBreaker $circuit,
    ) {}

    /**
     * Выполняет GET-запрос к МойСклад API.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    public function get(string $uri, array $query = []): array
    {
        return $this->request('GET', $uri, ['query' => $query]);
    }

    /**
     * Выполняет POST-запрос к МойСклад API.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function post(string $uri, array $data = []): array
    {
        return $this->request('POST', $uri, ['json' => $data]);
    }

    /**
     * Выполняет PUT-запрос к МойСклад API.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function put(string $uri, array $data = []): array
    {
        return $this->request('PUT', $uri, ['json' => $data]);
    }

    /**
     * Выполняет PATCH-запрос к МойСклад API.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function patch(string $uri, array $data = []): array
    {
        return $this->request('PATCH', $uri, ['json' => $data]);
    }

    /**
     * Выполняет DELETE-запрос к МойСклад API.
     */
    public function delete(string $uri): void
    {
        $this->request('DELETE', $uri);
    }

    /**
     * Выполняет запрос к МойСклад API с retry/circuit-breaker/rate-limit защитой.
     *
     * Шаги:
     * - Проверить circuit breaker перед каждой попыткой.
     * - Отправить запрос через throttledSend (Redis-ограничение параллелизма).
     * - При 2xx — зафиксировать успех в circuit breaker и вернуть тело ответа.
     * - При 401 — открыть auth-предохранитель и бросить MoySkladApiDisabledException.
     * - При 429/1073 — ждать и повторить; при исчерпании попыток бросить исключение.
     * - При 5xx — считать ошибки; при достижении порога открыть server-предохранитель.
     * - При прочих 4xx — немедленно бросить исключение без retry.
     *
     * @param  array<string, mixed>  $options
     * @return array<string, mixed>
     *
     * @throws MoySkladException
     */
    private function request(string $method, string $uri, array $options = []): array
    {
        try {
            $response = $this->attemptRequest($method, $uri, $options);
        } catch (MoySkladException $e) {
            Event::dispatch(new MoySkladRequestFailed($method, $uri, $e));

            throw $e;
        }

        Event::dispatch(new MoySkladRequestSucceeded($method, $uri, $response));

        return $response;
    }

    /**
     * Выполняет цикл retry/circuit-breaker/rate-limit для одного логического запроса.
     *
     * Вынесено из request() отдельным методом, чтобы там остался единственный вход/выход из
     * цикла — это даёт ровно одну точку диспатча {@see MoySkladRequestSucceeded}/
     * {@see MoySkladRequestFailed} независимо от того, на какой попытке/статусе решился исход.
     *
     * @param  array<string, mixed>  $options
     * @return array<string, mixed>
     *
     * @throws MoySkladException
     */
    private function attemptRequest(string $method, string $uri, array $options = []): array
    {
        $maxAttempts = (int) config('moysklad-client.retry.max_attempts', 3);
        $sleepMs = (int) config('moysklad-client.retry.sleep_ms', 1000);

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $this->circuit->guard();

            try {
                $response = $this->throttledSend($method, $uri, $options);
            } catch (MoySkladException $e) {
                if ($attempt < $maxAttempts) {
                    usleep($sleepMs * 1_000);

                    continue;
                }
                throw $e;
            }

            $this->proactiveRateLimit($response);

            if ($response->successful()) {
                $this->circuit->recordSuccess();

                return $response->json() ?? [];
            }

            $status = $response->status();

            if ($status === 401) {
                $this->circuit->openAuth();
                throw new MoySkladApiDisabledException(
                    'МойСклад: токен невалиден (401). Клиент отключён на '.config('moysklad-client.circuit.auth_ttl').' сек.',
                    (int) config('moysklad-client.circuit.auth_ttl', 3600),
                );
            }

            if ($status === 429 || $this->isMsError($response, self::MS_ERROR_PARALLEL_LIMIT)) {
                if ($attempt < $maxAttempts) {
                    usleep($sleepMs * 1_000);

                    continue;
                }

                throw new MoySkladException(
                    "МойСклад: rate limit, исчерпаны все попытки ({$maxAttempts}). {$method} {$uri}"
                );
            }

            if ($status >= 500) {
                $failures = $this->circuit->recordServerFailure();
                $threshold = (int) config('moysklad-client.circuit.server_threshold', 5);

                if ($failures >= $threshold) {
                    $this->circuit->openServer();
                    throw new MoySkladApiDisabledException(
                        "МойСклад: {$threshold} ошибок 5xx подряд. Клиент отключён на ".config('moysklad-client.circuit.server_ttl').' сек.',
                        (int) config('moysklad-client.circuit.server_ttl', 600),
                    );
                }

                if ($attempt < $maxAttempts) {
                    usleep($sleepMs * 2 * 1_000);

                    continue;
                }

                throw new MoySkladException(
                    "МойСклад: ошибка сервера {$status}, исчерпаны все попытки ({$maxAttempts}). {$method} {$uri}"
                );
            }

            $this->throwFromResponse($response, $method, $uri, $options);
        }

        throw new MoySkladException("МойСклад: непредвиденный выход из цикла. {$method} {$uri}");
    }

    /**
     * Оборачивает HTTP-вызов в Redis::throttle для ограничения параллельных запросов.
     *
     * Шаги:
     * - Взять лимиты requests/window из конфига.
     * - Ждать до 5 сек, пока освободится слот (block(5)).
     * - При получении слота — выполнить send(); иначе — бросить MoySkladException.
     *
     * @param  array<string, mixed>  $options
     */
    private function throttledSend(string $method, string $uri, array $options): Response
    {
        $requests = (int) config('moysklad-client.rate_limit.redis_requests', 45);
        $window = (int) config('moysklad-client.rate_limit.redis_window', 3);

        /** @var Response $response */
        $response = Redis::throttle('moysklad-client.rate_limit')
            ->allow($requests)
            ->every($window)
            ->block(5)
            ->then(
                fn () => $this->send($method, $uri, $options),
                fn () => throw new MoySkladException(
                    "МойСклад: локальный rate-limit превышен (Redis throttle {$requests} req/{$window}s)."
                ),
            );

        return $response;
    }

    /**
     * Выполняет один HTTP-запрос к МойСклад без retry-логики.
     *
     * Шаги:
     * - Собрать полный URL из base_url + uri.
     * - Настроить HTTP-клиент: Bearer-токен, gzip, таймауты.
     * - Выполнить запрос методом match по HTTP-методу.
     *
     * @param  array<string, mixed>  $options
     */
    private function send(string $method, string $uri, array $options): Response
    {
        $url = rtrim((string) config('moysklad-client.base_url'), '/').'/'.ltrim($uri, '/');

        $pending = Http::withToken((string) config('moysklad-client.token'))
            ->withHeaders([
                'Accept' => 'application/json;charset=utf-8',
                'Accept-Encoding' => 'gzip',
            ])
            ->withOptions(['connect_timeout' => config('moysklad-client.connect_timeout', 3)])
            ->timeout((int) config('moysklad-client.timeout', 10));

        return match ($method) {
            'GET' => $pending->get($url, $options['query'] ?? []),
            'POST' => $pending->post($url, $options['json'] ?? []),
            'PUT' => $pending->put($url, $options['json'] ?? []),
            'PATCH' => $pending->patch($url, $options['json'] ?? []),
            'DELETE' => $pending->delete($url),
        };
    }

    /**
     * Превентивное торможение по заголовкам rate-limit ответа.
     *
     * Шаги:
     * - Прочитать заголовок X-RateLimit-Remaining из ответа.
     * - Если remaining ≤ порогу из конфига — прочитать X-Lognex-Retry-After.
     * - Вызвать usleep() на указанное время (минимум 1 сек), чтобы не получить 429.
     */
    private function proactiveRateLimit(Response $response): void
    {
        $remaining = $response->header('X-RateLimit-Remaining');

        if ($remaining === null || $remaining === '') {
            return;
        }

        $threshold = (int) config('moysklad-client.rate_limit.remaining_threshold', 5);

        if ((int) $remaining <= $threshold) {
            $retryAfterMs = (int) $response->header('X-Lognex-Retry-After');
            $sleepUs = ($retryAfterMs > 0 ? $retryAfterMs : 1000) * 1_000;
            usleep($sleepUs);
        }
    }

    /**
     * Проверяет наличие внутреннего кода ошибки МойСклад в теле ответа.
     *
     * Шаги:
     * - Извлечь массив errors из JSON-тела ответа.
     * - Вернуть true, если хотя бы один элемент содержит указанный code.
     */
    private function isMsError(Response $response, int $code): bool
    {
        foreach ((array) $response->json('errors', []) as $error) {
            if (($error['code'] ?? null) === $code) {
                return true;
            }
        }

        return false;
    }

    /**
     * Разбирает ошибку из ответа и бросает MoySkladException.
     *
     * Шаги:
     * - Извлечь первую ошибку и её code из массива errors.
     * - Залогировать контекст запроса и ответа через Log::error.
     * - Бросить MoySkladException с HTTP-статусом и текстом ошибки.
     *
     * @param  array<string, mixed>  $options
     *
     * @throws MoySkladException
     */
    private function throwFromResponse(Response $response, string $method, string $uri, array $options = []): never
    {
        $errors = (array) $response->json('errors', []);
        $first = $errors[0] ?? [];
        $message = $first['error'] ?? "HTTP {$response->status()}";
        $msCode = $first['code'] ?? null;

        Log::error('MoySkladClient: ошибка запроса.', $this->sanitizeForLog([
            'method' => $method,
            'uri' => $uri,
            'status' => $response->status(),
            'ms_code' => $msCode,
            'ms_error' => $message,
            'payload' => $options['json'] ?? $options['query'] ?? [],
        ]));

        throw new MoySkladException(
            "МойСклад [{$response->status()}] {$message}".($msCode !== null ? " (code: {$msCode})" : ''),
            $response->status(),
        );
    }
}
