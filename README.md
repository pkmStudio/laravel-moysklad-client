# pkmstudio/moysklad-client

> Generic Laravel client for the MoySklad (МойСклад) JSON API v1.2 — transport only, no business logic.

`pkmstudio/moysklad-client` gives Laravel apps a hardened HTTP client and a DTO-ready endpoint layer
for the MoySklad JSON API:

- Bearer auth, retry (429 / internal rate-limit code 1073 / 5xx), proactive rate-limit backoff via
  `X-RateLimit-Remaining`, local Redis-based rate/concurrency guards, and outgoing payload checks;
- a two-state circuit breaker (auth / server) that stops hammering a dead or misconfigured account;
- SDK-style APIs with package DTOs, plus deprecated legacy endpoints for products, bundles, product
  folders, counterparties and customer orders while existing consumers migrate;
- a queue job middleware that releases a job (instead of failing it) while the circuit is open;
- a `NullMoySkladClient` no-op implementation for dev/test environments without a real token;
- `MoySkladRequestSucceeded`/`MoySkladRequestFailed` events after every request, with no listeners
  bound by default — a ready-made extension point for the consuming app.

The package never imports anything from a consuming application's `App\...` namespace. Business logic
— mapping your own models to MoySklad DTOs, deciding what to sync and when — belongs in your app,
built on top of this client. See `plan-moysklad.md` in the `dan-vehicles` repo for the design rationale
and the `Warehouse/MoySklad` feature that consumes this package.

## Why this package

This client was extracted from a larger, single-app MoySklad integration where transport code
(HTTP client, circuit breaker, endpoints) and business code (mapping a specific `Nomenclature` model
to a product payload, deciding delete vs. archive) were tangled together in the same namespace. This
package keeps only the transport/endpoint layer, which has zero knowledge of any specific application's
domain models.

**Not included on purpose:**

- Business-specific "Resource" orchestration (e.g. "sync this Eloquent model to MoySklad and record
  the result") — write this in your app against the endpoints below.
- Order-status (`state`) as a fixed enum — MoySklad account workflow states are configured per
  account, so `CustomerOrderEndpoint::findStateByName()` takes a plain string.
- A notification implementation (Telegram/Slack/...) — bind your own `MoySkladNotifierInterface`
  implementation; the package ships a no-op default.

## Requirements

- PHP `^8.3 || ^8.4`
- Laravel components `^12.0 || ^13.0`
- A Redis connection usable by `Illuminate\Support\Facades\Redis::throttle()` and `Redis::funnel()`
  (used for local rate/concurrency guards — see [Rate limiting](#rate-limiting)).

## Installation

Before Packagist or a first stable tag, add the repository as a Composer VCS or path repository in
the consuming Laravel app:

```json
{
  "repositories": [
    { "type": "vcs", "url": "https://github.com/pkmStudio/moysklad-client" }
  ],
  "require": {
    "pkmstudio/moysklad-client": "dev-master"
  }
}
```

For local development with a sibling package:

```json
{
  "repositories": [
    { "type": "path", "url": "../packages/moysklad-client", "options": { "symlink": true } }
  ],
  "require": {
    "pkmstudio/moysklad-client": "@dev"
  }
}
```

Publish the config:

```bash
php artisan vendor:publish --tag=moysklad-client-config
```

## Configuration

```php
// config/moysklad-client.php
return [
    'enabled' => env('MOYSKLAD_ENABLED', true),   // false -> NullMoySkladClient, no network calls

    'token' => env('MOYSKLAD_TOKEN'),
    'base_url' => env('MOYSKLAD_BASE_URL', 'https://api.moysklad.ru/api/remap/1.2'),

    'connect_timeout' => (int) env('MOYSKLAD_CONNECT_TIMEOUT', 10),
    'timeout' => (int) env('MOYSKLAD_TIMEOUT', 30),
    'allow_redirects' => (bool) env('MOYSKLAD_ALLOW_REDIRECTS', true),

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
        'remaining_threshold' => (int) env('MOYSKLAD_RATE_LIMIT_THRESHOLD', 5),
        'redis_requests' => (int) env('MOYSKLAD_REDIS_REQUESTS', 45),
        'redis_window' => (int) env('MOYSKLAD_REDIS_WINDOW', 3),
        'block_seconds' => (int) env('MOYSKLAD_REDIS_BLOCK_SECONDS', 5),
        'account_concurrency' => (int) env('MOYSKLAD_ACCOUNT_CONCURRENCY', 20),
        'user_concurrency' => (int) env('MOYSKLAD_USER_CONCURRENCY', 5),
        'redis_key' => env('MOYSKLAD_REDIS_KEY', 'moysklad-client'),
    ],

    'payload' => [
        'max_bytes' => (int) env('MOYSKLAD_PAYLOAD_MAX_BYTES', 20 * 1024 * 1024),
        'max_array_items' => (int) env('MOYSKLAD_PAYLOAD_MAX_ARRAY_ITEMS', 1000),
    ],

    'cache' => [
        'enabled' => (bool) env('MOYSKLAD_CACHE_ENABLED', false),
        'store' => env('MOYSKLAD_CACHE_STORE'),
        'prefix' => env('MOYSKLAD_CACHE_PREFIX', 'moysklad-client'),
        'default_ttl' => (int) env('MOYSKLAD_CACHE_TTL', 300),
        'ttl' => [
            'entity/product/metadata' => 3600,
            'entity/product' => 300,
        ],
    ],

    // Account-level defaults some consumers need for Organization/Store meta (e.g. when creating
    // customer orders). Not used by the client/endpoints themselves. No hardcoded default —
    // each application must set its own account's UUIDs.
    'organization_id' => env('MOYSKLAD_ORGANIZATION_ID'),
    'store_id' => env('MOYSKLAD_STORE_ID'),
];
```

## Usage

```php
use PkmStudio\MoySkladClient\Facade\MoySkladClient;
use PkmStudio\MoySkladClient\DTOs\ProductDto;

$product = MoySkladClient::productsApi()->createProduct(new ProductDto(
    name: 'Brake pad set ABC-123',
    article: 'ABC-123',
    externalCode: 'nomenclature:42',
));
```

Or inject `MoySkladClientSdk` directly instead of the facade:

```php
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\DTOs\ProductDto;

final readonly class NomenclatureSyncService
{
    public function __construct(
        private MoySkladClientSdk $moySklad,
    ) {}

    public function sync(Nomenclature $nomenclature): void
    {
        $products = $this->moySklad->productsApi()->getProducts(
            filter: "externalCode=nomenclature:{$nomenclature->id}",
        );

        $created = $this->moySklad->productsApi()->createProduct(new ProductDto(
            name: $nomenclature->name,
            externalCode: "nomenclature:{$nomenclature->id}",
        ));
    }
}
```

### SDK-style APIs

| API | Entity | Notable methods |
|---|---|---|
| `productsApi()` | `product` | `getProducts`, `getProductById`, `createProduct`, `createProductsBatch`, `updateProduct`, `deleteProduct`, `deleteProductsBatch`, `getMetadata` |

SDK-style APIs mirror the official `moysklad/remap-1.2-php-sdk` method names, but expose this
package's `DTOs/*` classes instead of `Model/*` to avoid confusion with Eloquent models. All calls run
through this package's Laravel transport, config, events, Redis rate/concurrency guards, retry, circuit
breaker and optional GET cache.

### Legacy endpoints

Legacy endpoint accessors and low-level `get/post/put/patch/delete` shortcuts are marked
`@deprecated`. They remain temporarily to avoid breaking existing consumers.

| Endpoint | Entity | Notable methods |
|---|---|---|
| `products()` | `product` | `findByArticle`, `findByExternalCode`, `create`, `updateById`, `archiveById`, `deleteById`, `productMeta` |
| `bundles()` | `bundle` | `findById`, `findByArticle`, `create`, `updateById`, `archiveById`, `deleteById` |
| `productFolders()` | `productfolder` | `findByName`, `findByNameAndParent`, `create`, `ensureByName`, `ensurePath`, `findById`, `containsProduct` |
| `counterparties()` | `counterparty` | `findByName` |
| `customerOrders()` | `customerorder` | `iterateByPeriod`, `getPositions`, `findByExternalCode`, `create`, `findStateByName`, `updateState` |

The current hand-written endpoints still expose legacy array-compatible methods. New full-coverage
endpoints should be DTO-first: package DTOs for request/response shapes, with arrays kept only as the
wire format inside the transport.

## Optional cache

GET cache is disabled by default. When `moysklad-client.cache.enabled` is true, only successful JSON
`GET` responses are cached. Cache keys include token hash, method, URI, query and response mode.
`POST`, `PUT`, `PATCH` and `DELETE` invalidate entity-level tags when the selected Laravel cache store
supports tags; stores without tags keep working but cannot invalidate related GET cache automatically.

## Circuit breaker

Two independent breakers protect the account and your queue workers from hammering a dead API:

- **auth**: opens on a 401 response (bad/revoked token), blocks for `circuit.auth_ttl` seconds.
- **server**: opens after `circuit.server_threshold` consecutive 5xx responses, blocks for
  `circuit.server_ttl` seconds.

While either breaker is open, every call throws `MoySkladApiDisabledException` immediately (`guard()`
runs before every attempt) — no further HTTP calls are made until the TTL expires.

### Notifications

`MoySkladCircuitBreaker` calls `MoySkladNotifierInterface::notify()` when a breaker opens. The package
binds a no-op `NullMoySkladNotifier` by default; override the binding in your own service provider to
wire up Telegram/Slack/email:

```php
$this->app->bind(MoySkladNotifierInterface::class, TelegramMoySkladNotifier::class);
```

## Rate limiting

Three layers, all automatic:

1. **Proactive**: if the response's `X-RateLimit-Remaining` header drops to
   `rate_limit.remaining_threshold` or below, the client sleeps for `X-Lognex-Retry-After`
   milliseconds before continuing — avoiding a 429 rather than reacting to one.
2. **Account request rate**: every request is wrapped in
   `Redis::throttle(...)->allow(rate_limit.redis_requests)->every(rate_limit.redis_window)`, matching
   MoySklad's default 45 requests / 3 seconds account limit.
3. **Local concurrency guard**: each request also passes through two `Redis::funnel()` guards:
   `rate_limit.account_concurrency` (default 20) and `rate_limit.user_concurrency` (default 5).

The client validates outgoing JSON before sending it: arrays over `payload.max_array_items` and bodies
over `payload.max_bytes` fail locally with `MoySkladException`. **All rate/concurrency guards require
a working Redis connection** usable by `Illuminate\Support\Facades\Redis`.

## Queue job middleware

```php
use PkmStudio\MoySkladClient\Jobs\Middleware\MoySkladJobMiddleware;

class SyncProductJob implements ShouldQueue
{
    public function middleware(): array
    {
        return [new MoySkladJobMiddleware()];
    }

    public function handle(MoySkladClientSdk $moySklad): void { /* ... */ }
}
```

When the circuit breaker is open, the job is released with the breaker's recommended delay instead of
failing. **Caveat, carried over intentionally from the original integration**: any other exception
raised inside the job is only logged by this middleware, not re-thrown — the job is considered handled
(no retry, no `failed_jobs` entry). Decide whether to keep this behavior or make it rethrow
before relying on it for production observability.

## Events

Every request dispatches exactly one of two events, regardless of which attempt/status decided the
outcome:

- `PkmStudio\MoySkladClient\Events\MoySkladRequestSucceeded` — `method`, `uri`, `response` (decoded
  body of the successful request).
- `PkmStudio\MoySkladClient\Events\MoySkladRequestFailed` — `method`, `uri`, `exception` (the
  `MoySkladException`/`MoySkladApiDisabledException` that was ultimately thrown, after retries and
  circuit-breaker logic were already applied).

**The package binds no listeners to either event.** They exist purely as an extension point —
register your own listener if you need metrics, alerting, audit logging, or a manual fallback:

```php
use PkmStudio\MoySkladClient\Events\MoySkladRequestFailed;

Event::listen(MoySkladRequestFailed::class, function (MoySkladRequestFailed $event): void {
    Log::warning("MoySklad {$event->method} {$event->uri} failed: {$event->exception->getMessage()}");
});
```

`NullMoySkladClient` never dispatches these — there's no real outcome to report when calls are
suppressed.

## Testing

```bash
composer install
vendor/bin/pest
```

Tests use `orchestra/testbench` and don't require a real MoySklad account or a real Redis server —
HTTP calls are faked via `Http::fake()`, and `Redis::throttle()` is faked to always grant a slot
immediately (or, in one test, to always deny one) so the retry/circuit-breaker logic under test is
exercised deterministically. Coverage includes: successful requests, auth headers, 401 → circuit
open, 429 → retry, 5xx → circuit trips at threshold, non-retryable 4xx → immediate throw, local
throttle denial → retried, the `MoySkladRequestSucceeded`/`MoySkladRequestFailed` dispatch contract,
plus every endpoint's cache behavior and the job middleware.

## License

This package is open source software licensed under the [MIT license](LICENSE).
