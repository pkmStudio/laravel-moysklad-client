<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladCacheRepositoryInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladCircuitBreakerInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladPayloadSerializerInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladRateLimiterInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\RawMoySkladPayload;
use PkmStudio\MoySkladClient\Enums\MoySkladResponseMode;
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
 *  - локальный rate/concurrency-limit через Redis;
 *  - проверки payload перед отправкой;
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
    private const int MS_ERROR_PARALLEL_LIMIT = 1073;

    private readonly MoySkladRateLimiterInterface $rateLimiter;

    private readonly MoySkladPayloadGuard $payloadGuard;

    private readonly MoySkladCacheRepositoryInterface $cache;

    private readonly MoySkladPayloadSerializerInterface $payloadSerializer;

    public function __construct(
        private readonly MoySkladCircuitBreakerInterface $circuit,
        ?MoySkladRateLimiterInterface $rateLimiter = null,
        ?MoySkladPayloadGuard $payloadGuard = null,
        ?MoySkladCacheRepositoryInterface $cache = null,
        ?MoySkladPayloadSerializerInterface $payloadSerializer = null,
    ) {
        $this->rateLimiter = $rateLimiter ?? new MoySkladRateLimiter;
        $this->payloadGuard = $payloadGuard ?? new MoySkladPayloadGuard;
        $this->cache = $cache ?? new MoySkladCacheRepository;
        $this->payloadSerializer = $payloadSerializer ?? new MoySkladPayloadSerializer;
    }

    /**
     * Выполняет универсальный запрос к МойСклад API.
     *
     * @throws MoySkladException
     */
    public function send(MoySkladRequest $request): MoySkladResponse
    {
        if ($cached = $this->cache->get($request)) {
            Event::dispatch(new MoySkladRequestSucceeded($request->method, $request->uri, $cached->array()));

            return $cached;
        }

        try {
            $response = $this->attemptRequest($request);
        } catch (MoySkladException $e) {
            Event::dispatch(new MoySkladRequestFailed($request->method, $request->uri, $e));

            throw $e;
        }

        $this->cache->put($request, $response);
        $this->cache->invalidateFor($request);

        Event::dispatch(new MoySkladRequestSucceeded($request->method, $request->uri, $response->array()));

        return $response;
    }

    /**
     * Выполняет GET-запрос к МойСклад API.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     *
     * @deprecated Используйте send(MoySkladRequest $request) и DTO-first group API-классы.
     */
    public function get(string $uri, array $query = []): array
    {
        return $this->send(MoySkladRequest::get($uri, $query))->array();
    }

    /**
     * Выполняет POST-запрос к МойСклад API.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @deprecated Используйте send(MoySkladRequest $request) и DTO-first group API-классы.
     */
    public function post(string $uri, array $data = []): array
    {
        return $this->send(MoySkladRequest::post($uri, RawMoySkladPayload::fromArray($data)))->array();
    }

    /**
     * Выполняет PUT-запрос к МойСклад API.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @deprecated Используйте send(MoySkladRequest $request) и DTO-first group API-классы.
     */
    public function put(string $uri, array $data = []): array
    {
        return $this->send(MoySkladRequest::put($uri, RawMoySkladPayload::fromArray($data)))->array();
    }

    /**
     * Выполняет PATCH-запрос к МойСклад API.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @deprecated Используйте send(MoySkladRequest $request) и DTO-first group API-классы.
     */
    public function patch(string $uri, array $data = []): array
    {
        return $this->send(MoySkladRequest::patch($uri, RawMoySkladPayload::fromArray($data)))->array();
    }

    /**
     * Выполняет DELETE-запрос к МойСклад API.
     *
     * @param  array<string, mixed>  $query
     *
     * @deprecated Используйте send(MoySkladRequest $request) и DTO-first group API-классы.
     */
    public function delete(string $uri, array $query = []): void
    {
        $this->send(MoySkladRequest::delete($uri, $query));
    }

    /**
     * Выполняет цикл retry/circuit-breaker/rate-limit для одного логического запроса.
     *
     * Шаги:
     * - Проверить circuit breaker перед каждой попыткой.
     * - Отправить запрос через MoySkladRateLimiter (Redis rate/concurrency limits).
     * - При 2xx — зафиксировать успех в circuit breaker и вернуть тело ответа.
     * - При 401 — открыть auth-предохранитель и бросить MoySkladApiDisabledException.
     * - При 429/1073 — ждать и повторить; при исчерпании попыток бросить исключение.
     * - При 5xx — считать ошибки; при достижении порога открыть server-предохранитель.
     * - При прочих 4xx — немедленно бросить исключение без retry.
     *
     * @throws MoySkladException
     */
    private function attemptRequest(MoySkladRequest $request): MoySkladResponse
    {
        $jsonPayload = $this->jsonPayload($request);

        $this->payloadGuard->guard($jsonPayload);

        $maxAttempts = (int) config('moysklad-client.retry.max_attempts', 3);
        $sleepMs = (int) config('moysklad-client.retry.sleep_ms', 1000);

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $this->circuit->guard();

            try {
                /** @var Response $response */
                $response = $this->rateLimiter->run(fn () => $this->dispatch($request));
            } catch (MoySkladException $e) {
                if ($attempt < $maxAttempts) {
                    usleep($sleepMs * 1_000);

                    continue;
                }
                throw $e;
            }

            $this->proactiveRateLimit($response);

            if ($response->successful() || $this->isAllowedRedirectResponse($response, $request)) {
                $this->circuit->recordSuccess();

                return $this->toMoySkladResponse($response, $request->responseMode);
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
                    usleep($this->retryAfterMs($response, $sleepMs) * 1_000);

                    continue;
                }

                throw new MoySkladException(
                    "МойСклад: rate limit, исчерпаны все попытки ({$maxAttempts}). {$request->method} {$request->uri}"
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
                    "МойСклад: ошибка сервера {$status}, исчерпаны все попытки ({$maxAttempts}). {$request->method} {$request->uri}"
                );
            }

            $this->throwFromResponse($response, $request);
        }

        throw new MoySkladException("МойСклад: непредвиденный выход из цикла. {$request->method} {$request->uri}");
    }

    /**
     * Выполняет один HTTP-запрос к МойСклад без retry-логики.
     *
     * Шаги:
     * - Собрать полный URL из base_url + uri.
     * - Настроить HTTP-клиент: Bearer-токен, gzip, таймауты.
     * - Выполнить запрос методом match по HTTP-методу.
     */
    private function dispatch(MoySkladRequest $request): Response
    {
        $url = rtrim((string) config('moysklad-client.base_url'), '/').'/'.ltrim($request->uri, '/');

        $pending = Http::withToken((string) config('moysklad-client.token'))
            ->withHeaders(array_merge([
                'Accept' => 'application/json;charset=utf-8',
                'Accept-Encoding' => 'gzip',
            ], $request->headers))
            ->withOptions([
                'connect_timeout' => config('moysklad-client.connect_timeout', 3),
                'allow_redirects' => $request->responseMode === MoySkladResponseMode::Redirect
                    ? false
                    : (bool) config('moysklad-client.allow_redirects', true),
            ])
            ->timeout((int) config('moysklad-client.timeout', 10));

        return match ($request->method) {
            'GET' => $pending->get($url, $request->query),
            'POST' => $pending->send('POST', $url, ['query' => $request->query, 'json' => $this->jsonPayload($request)]),
            'PUT' => $pending->send('PUT', $url, ['query' => $request->query, 'json' => $this->jsonPayload($request)]),
            'PATCH' => $pending->send('PATCH', $url, ['query' => $request->query, 'json' => $this->jsonPayload($request)]),
            'DELETE' => $pending->send('DELETE', $url, ['query' => $request->query]),
        };
    }

    /**
     * @return array<mixed>
     */
    private function jsonPayload(MoySkladRequest $request): array
    {
        return $this->payloadSerializer->serialize($request->payload);
    }

    private function toMoySkladResponse(Response $response, MoySkladResponseMode $mode): MoySkladResponse
    {
        return new MoySkladResponse(
            status: $response->status(),
            headers: $response->headers(),
            json: match ($mode) {
                MoySkladResponseMode::Json => $response->json() ?? [],
                MoySkladResponseMode::Empty,
                MoySkladResponseMode::Binary,
                MoySkladResponseMode::Redirect => [],
            },
            body: $response->body(),
            mode: $mode,
        );
    }

    private function isAllowedRedirectResponse(Response $response, MoySkladRequest $request): bool
    {
        return $request->responseMode === MoySkladResponseMode::Redirect
            && $response->status() >= 300
            && $response->status() < 400;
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

    private function retryAfterMs(Response $response, int $fallbackMs): int
    {
        $retryAfter = (int) $response->header('X-Lognex-Retry-After');

        return $retryAfter > 0 ? $retryAfter : $fallbackMs;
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
     * @throws MoySkladException
     */
    private function throwFromResponse(Response $response, MoySkladRequest $request): never
    {
        $errors = (array) $response->json('errors', []);
        $first = $errors[0] ?? [];
        $message = $first['error'] ?? "HTTP {$response->status()}";
        $msCode = $first['code'] ?? null;
        $payload = $this->jsonPayload($request);

        Log::error('MoySkladClient: ошибка запроса.', $this->sanitizeForLog([
            'method' => $request->method,
            'uri' => $request->uri,
            'status' => $response->status(),
            'ms_code' => $msCode,
            'ms_error' => $message,
            'payload' => $payload !== [] ? $payload : $request->query,
        ]));

        throw new MoySkladException(
            "МойСклад [{$response->status()}] {$message}".($msCode !== null ? " (code: {$msCode})" : ''),
            $response->status(),
        );
    }
}
