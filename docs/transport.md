# Transport

SDK использует общий Laravel transport для всех `*Api()` и legacy endpoints. Это главное отличие от простого набора DTO: приложение получает защиту от лимитов, временных отказов и случайных повторов на одном уровне.

## Config

```php
return [
    'enabled' => env('MOYSKLAD_ENABLED', true),
    'token' => env('MOYSKLAD_TOKEN'),
    'base_url' => env('MOYSKLAD_BASE_URL', 'https://api.moysklad.ru/api/remap/1.2'),

    'retry' => [
        'max_attempts' => (int) env('MOYSKLAD_RETRY_MAX', 3),
        'sleep_ms' => (int) env('MOYSKLAD_RETRY_SLEEP_MS', 1000),
    ],

    'circuit' => [
        'auth_ttl' => (int) env('MOYSKLAD_CIRCUIT_AUTH_TTL', 3600),
        'server_ttl' => (int) env('MOYSKLAD_CIRCUIT_SERVER_TTL', 600),
        'server_threshold' => (int) env('MOYSKLAD_CIRCUIT_SERVER_THRESHOLD', 5),
    ],

    'rate_limit' => [
        'driver' => env('MOYSKLAD_RATE_LIMIT_DRIVER', 'auto'), // auto|redis|none
        'remaining_threshold' => (int) env('MOYSKLAD_RATE_LIMIT_THRESHOLD', 5),
        'redis_requests' => (int) env('MOYSKLAD_REDIS_REQUESTS', 45),
        'redis_window' => (int) env('MOYSKLAD_REDIS_WINDOW', 3),
        'block_seconds' => (int) env('MOYSKLAD_REDIS_BLOCK_SECONDS', 5),
        'account_concurrency' => (int) env('MOYSKLAD_ACCOUNT_CONCURRENCY', 20),
        'user_concurrency' => (int) env('MOYSKLAD_USER_CONCURRENCY', 5),
    ],

    'payload' => [
        'max_bytes' => (int) env('MOYSKLAD_PAYLOAD_MAX_BYTES', 20 * 1024 * 1024),
        'max_array_items' => (int) env('MOYSKLAD_PAYLOAD_MAX_ARRAY_ITEMS', 1000),
    ],
];
```

## Retry И Rate Limit

Transport повторяет запросы для `429`, внутреннего rate-limit кода `1073` и `5xx`. Proactive backoff работает всегда и учитывает `X-RateLimit-Remaining`/`X-Lognex-Retry-After`.

Redis guards опциональны:

- `auto` - использует Redis limiter, если `illuminate/redis` доступен, иначе работает без distributed guards;
- `redis` - явно требует Redis limiter;
- `none` - отключает Redis guards и просто выполняет запрос.

В `auto` режиме, если Redis установлен, но недоступен в момент запроса, SDK один раз пишет warning в log и продолжает через pass-through limiter. В `redis` режиме такая проблема считается ошибкой конфигурации.

При `redis` driver используются:

- `Redis::throttle()` для частоты запросов;
- `Redis::funnel()` для параллельности на account и user уровне.

Чтобы включить Redis guards в production:

```dotenv
MOYSKLAD_RATE_LIMIT_DRIVER=redis
```

Официально по ограничениям: [лимиты Remap](https://dev.moysklad.ru/doc/api/remap/1.2/#/restrictions).

## Circuit Breaker

Есть два независимых breaker:

- `auth` открывается на `401`;
- `server` открывается после серии `5xx`.

Пока breaker открыт, SDK выбрасывает `MoySkladApiDisabledException` без HTTP-запроса. Это защищает queue workers и cron jobs от бесполезного давления на API.

## Cache

GET cache выключен по умолчанию. Если включить `moysklad-client.cache.enabled`, кешируются только успешные JSON `GET` ответы. Ключ включает token hash, method, uri, query и response mode.

Write-запросы инвалидируют entity-level tags, если выбранный Laravel cache store поддерживает tags.

## Events

Каждый реальный HTTP-запрос dispatch-ит ровно одно событие:

- `MoySkladRequestSucceeded`;
- `MoySkladRequestFailed`.

```php
use PkmStudio\MoySkladClient\Events\MoySkladRequestFailed;

Event::listen(MoySkladRequestFailed::class, function (MoySkladRequestFailed $event): void {
    Log::warning("MoySklad {$event->method} {$event->uri}: {$event->exception->getMessage()}");
});
```

`NullMoySkladClient` события не отправляет.

## Queue Middleware

```php
use Illuminate\Contracts\Queue\ShouldQueue;
use PkmStudio\MoySkladClient\Jobs\Middleware\MoySkladJobMiddleware;
use PkmStudio\MoySkladClient\MoySkladClientSdk;

final class SyncProductJob implements ShouldQueue
{
    public function middleware(): array
    {
        return [new MoySkladJobMiddleware()];
    }

    public function handle(MoySkladClientSdk $moySklad): void
    {
        // sync logic
    }
}
```

Когда circuit breaker открыт, middleware releases job с рекомендованной задержкой.
