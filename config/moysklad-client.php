<?php

declare(strict_types=1);

return [
    /*
     * Если false, все HTTP-запросы к МойСклад API подавляются (NullMoySkladClient).
     * Удобно для dev/test окружений, где токен отсутствует или не нужен.
     */
    'enabled' => (bool) env('MOYSKLAD_ENABLED', true),

    'token' => env('MOYSKLAD_TOKEN'),
    'base_url' => env('MOYSKLAD_BASE_URL', 'https://api.moysklad.ru/api/remap/1.2'),

    /*
     * Таймауты (секунды).
     * connect_timeout - максимум на TCP-рукопожатие (сеть лежит -> падаем быстро).
     * timeout - максимум на получение ответа от сервера.
     */
    'connect_timeout' => (int) env('MOYSKLAD_CONNECT_TIMEOUT', 10),
    'timeout' => (int) env('MOYSKLAD_TIMEOUT', 30),
    'allow_redirects' => (bool) env('MOYSKLAD_ALLOW_REDIRECTS', true),

    /*
     * Количество попыток при ошибках 429 / 1073 (внутренний код МойСклад "rate limit") / 5xx.
     * sleep_ms - пауза между попытками (для 5xx умножается на 2).
     */
    'retry' => [
        'max_attempts' => (int) env('MOYSKLAD_RETRY_MAX', 3),
        'sleep_ms' => (int) env('MOYSKLAD_RETRY_SLEEP_MS', 1000),
    ],

    /*
     * Circuit Breaker.
     * auth_ttl - на сколько секунд отключить клиент при 401 (по умолчанию час).
     * server_ttl - на сколько секунд отключить клиент после N ошибок 5xx подряд (по умолчанию 10 мин).
     * server_threshold - сколько последовательных 5xx нужно, чтобы открыть предохранитель.
     */
    'circuit' => [
        'auth_ttl' => (int) env('MOYSKLAD_CIRCUIT_AUTH_TTL', 3600),
        'server_ttl' => (int) env('MOYSKLAD_CIRCUIT_SERVER_TTL', 600),
        'server_threshold' => (int) env('MOYSKLAD_CIRCUIT_SERVER_THRESHOLD', 5),
    ],

    /*
     * Rate Limit.
     * Если X-RateLimit-Remaining опускается до порогового значения, клиент сам засыпает
     * до получения 429 (проактивное торможение).
     *
     * driver:
     * - auto: использовать Redis limiter, если illuminate/redis доступен, иначе pass-through.
     * - redis: требовать Redis limiter и падать с понятной ошибкой, если Redis-пакет недоступен.
     * - none: не использовать локальные distributed guards.
     *
     * redis_requests / redis_window - параметры Redis::throttle для Redis driver.
     */
    'rate_limit' => [
        'driver' => env('MOYSKLAD_RATE_LIMIT_DRIVER', 'auto'),
        'remaining_threshold' => (int) env('MOYSKLAD_RATE_LIMIT_THRESHOLD', 5),
        'redis_requests' => (int) env('MOYSKLAD_REDIS_REQUESTS', 45),
        'redis_window' => (int) env('MOYSKLAD_REDIS_WINDOW', 3),
        'block_seconds' => (int) env('MOYSKLAD_REDIS_BLOCK_SECONDS', 5),
        'account_concurrency' => (int) env('MOYSKLAD_ACCOUNT_CONCURRENCY', 20),
        'user_concurrency' => (int) env('MOYSKLAD_USER_CONCURRENCY', 5),
        'redis_key' => env('MOYSKLAD_REDIS_KEY', 'moysklad-client'),
    ],

    /*
     * Payload limits.
     * МойСклад ограничивает тело одного запроса 20 МБ и массивы 1000 элементами.
     * Проверяем это локально до отправки, чтобы не тратить rate-limit и получить понятную ошибку.
     */
    'payload' => [
        'max_bytes' => (int) env('MOYSKLAD_PAYLOAD_MAX_BYTES', 20 * 1024 * 1024),
        'max_array_items' => (int) env('MOYSKLAD_PAYLOAD_MAX_ARRAY_ITEMS', 1000),
    ],

    /*
     * Optional GET cache.
     * По умолчанию выключен: SDK-style методы должны отражать актуальное состояние API.
     * При включении кешируются только успешные GET JSON-ответы; write-запросы инвалидируют
     * entity-level tags там, где выбранный Laravel cache store поддерживает tags.
     */
    'cache' => [
        'enabled' => (bool) env('MOYSKLAD_CACHE_ENABLED', false),
        'store' => env('MOYSKLAD_CACHE_STORE'),
        'prefix' => env('MOYSKLAD_CACHE_PREFIX', 'moysklad-client'),
        'default_ttl' => (int) env('MOYSKLAD_CACHE_TTL', 300),
        'ttl' => [
            'entity/country' => 86400,
            'entity/currency' => 86400,
            'entity/uom' => 86400,
            'entity/product/metadata' => 3600,
            'entity/product' => 300,
        ],
    ],

    /*
     * Справочники аккаунта (статичные UUID организации/склада в МойСклад).
     * Не используются самим клиентом/эндпоинтами пакета — это account-level defaults для
     * потребителей пакета, которым нужна Organization/Store meta (например, при создании
     * заказов покупателя). Каждое приложение обязано задать свои значения через .env,
     * дефолт здесь намеренно пуст.
     */
    'organization_id' => env('MOYSKLAD_ORGANIZATION_ID'),
    'store_id' => env('MOYSKLAD_STORE_ID'),
];
