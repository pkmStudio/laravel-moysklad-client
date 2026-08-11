# pkmstudio/moysklad-client

Laravel-friendly клиент для JSON API МойСклад Remap 1.2: надежный transport, DTO-first SDK-слой и временные legacy endpoints для обратной совместимости.

Пакет дает Laravel-приложению:

- bearer-авторизацию, retry для `429`, внутреннего rate-limit кода `1073` и `5xx`;
- proactive backoff по `X-RateLimit-Remaining` и `X-Lognex-Retry-After`;
- Redis-based rate/concurrency guards через `Redis::throttle()` и `Redis::funnel()`;
- circuit breaker для проблем авторизации и серверных ошибок;
- DTO-first API-классы в разделах OpenAPI, которые проходят через Laravel transport пакета;
- deprecated legacy endpoints для старых array-based сценариев;
- `NullMoySkladClient` для dev/test окружений без реального токена;
- события `MoySkladRequestSucceeded` и `MoySkladRequestFailed` после каждого реального запроса;
- middleware для queue jobs, который откладывает задачу, пока circuit breaker открыт.

Пакет не содержит бизнес-логики конкретного приложения. Маппинг Eloquent-моделей в DTO МойСклад, правила синхронизации, upsert-стратегии и доменные решения должны жить в приложении-потребителе поверх этого SDK.

## Требования

- PHP `^8.3 || ^8.4`
- Laravel components `^12.0 || ^13.0`
- Redis connection, совместимый с `Illuminate\Support\Facades\Redis::throttle()` и `Redis::funnel()`

## Установка

До публикации стабильного тега подключите пакет как VCS repository:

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

Для локальной разработки рядом с приложением:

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

Опубликуйте config:

```bash
php artisan vendor:publish --tag=moysklad-client-config
```

## Конфигурация

```php
// config/moysklad-client.php
return [
    'enabled' => env('MOYSKLAD_ENABLED', true),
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

    'organization_id' => env('MOYSKLAD_ORGANIZATION_ID'),
    'store_id' => env('MOYSKLAD_STORE_ID'),
];
```

Если `enabled=false`, контейнер отдаст `NullMoySkladClient`: сетевые запросы не выполняются, read/write методы возвращают пустые ответы.

## Использование

Через facade:

```php
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductDto;
use PkmStudio\MoySkladClient\Facade\MoySkladClient;

$product = MoySkladClient::productsApi()->createProduct(new ProductDto(
    name: 'Комплект колодок ABC-123',
    article: 'ABC-123',
    externalCode: 'nomenclature:42',
));
```

Через dependency injection:

```php
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\Filters\ProductFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;

final readonly class NomenclatureSyncService
{
    public function __construct(
        private MoySkladClientSdk $moySklad,
    ) {}

    public function sync(Nomenclature $nomenclature): void
    {
        $products = $this->moySklad->productsApi()->getProducts(
            filter: ProductFilter::make()->externalCode("nomenclature:{$nomenclature->id}"),
        );

        $this->moySklad->productsApi()->createProduct(new ProductDto(
            name: $nomenclature->name,
            externalCode: "nomenclature:{$nomenclature->id}",
        ));
    }
}
```

## DTO-first API

Новый слой разложен по разделам OpenAPI внутри `PkmStudio\MoySkladClient\Api\*`: `Api\Dictionaries\*` и `Api\Documents\*`. Внутри каждой группы API-класс лежит в корне группы, DTO в `DTOs`, фильтры в `Filters`. Имена методов ориентированы на `operationId` из OpenAPI и официальную SDK там, где она покрывает группу, но вместо `Model/*` используются DTO пакета.

| Accessor | Entity | Покрытие |
|---|---|---|
| `assortmentsApi()` | `assortment` | агрегированный ассортимент, настройки, batch delete |
| `productsApi()` | `product` | товары, metadata, изображения, файлы, остатки по складам |
| `productFoldersApi()` | `productfolder` | группы товаров, batch create/update, batch delete |
| `bundlesApi()` | `bundle` | комплекты, batch операции, компоненты комплекта |
| `bonusProgramsApi()` | `bonusprogram` | бонусные программы, CRUD, batch delete |
| `bonusTransactionsApi()` | `bonustransaction` | бонусные операции, CRUD, batch create/update/delete |
| `discountsApi()` | `discount` | список скидок, округление, персональные/накопительные скидки, специальные цены |
| `webhooksApi()` | `webhook` | вебхуки, CRUD, batch create/update/delete |
| `webhookStocksApi()` | `webhookstock` | вебхуки на изменение остатков, CRUD, batch create/update/delete |
| `taxRatesApi()` | `taxrate` | ставки НДС, CRUD, batch create/delete |
| `salesChannelsApi()` | `saleschannel` | каналы продаж, CRUD, batch create/delete |
| `expenseItemsApi()` | `expenseitem` | статьи расходов, CRUD, batch create/delete |
| `salePlatformsApi()` | `saleplatform` | площадки для продаж, read-only routes |
| `labelsApi()` | `product`, `service`, `bundle`, `variant` | печать этикеток и ценников |
| `notificationsApi()` | `notification/settings` | настройки уведомлений текущего пользователя |
| `userSettingsApi()` | `context/usersettings` | настройки пользователя |
| `consignmentsApi()` | `consignment` | партии, metadata attributes, CRUD, batch create/delete |
| `contractsApi()` | `contract` | договоры, metadata attributes/states, CRUD, batch create/delete |
| `employeesApi()` | `employee` | сотрудники, доступы, права, роли, CRUD, batch create/delete |
| `processingPlanFoldersApi()` | `processingplanfolder` | группы техкарт, metadata, CRUD, batch create/delete |
| `processingPlansApi()` | `processingplan` | техкарты, metadata attributes, материалы, продукты, этапы, CRUD, batch create/delete |
| `processingProcessesApi()` | `processingprocess` | техпроцессы, позиции техпроцесса, CRUD, batch create/delete |
| `processingStagesApi()` | `processingstage` | этапы производства, исполнители, CRUD, batch create/delete |
| `projectsApi()` | `project` | проекты, metadata attributes, CRUD, batch create/delete |
| `customEntitiesApi()` | `customentity` | пользовательские справочники, metadata и элементы справочника |
| `currenciesApi()` | `currency` | валюты, CRUD, batch операции |
| `uomsApi()` | `uom` | единицы измерения, CRUD, batch операции |
| `countriesApi()` | `country` | страны, CRUD, batch операции |
| `regionsApi()` | `region` | регионы, read-only routes из OpenAPI |
| `retailStoresApi()` | `retailstore` | точки продаж, batch операции, мастер-точки |
| `groupsApi()` | `group` | отделы, CRUD |
| `priceTypesApi()` | `pricetype` | типы цен, цена по умолчанию, batch create/update |
| `companySettingsApi()` | `companysettings` | настройки компании, metadata, подписка |
| `servicesApi()` | `service` | услуги, batch операции, файлы |
| `variantsApi()` | `variant` | модификации товаров, metadata характеристик, batch операции |
| `thingsApi()` | `thing` | серийные номера, read-only routes |
| `storesApi()` | `store` | склады, metadata attributes, зоны, ячейки |
| `cashiersApi()` | `cashier` | кассиры розничных точек, read-only routes |
| `counterpartiesApi()` | `counterparty` | контрагенты, metadata, счета, контактные лица, события, файлы |
| `organizationsApi()` | `organization` | юрлица, metadata attributes, счета, batch операции |
| `tasksApi()` | `task` | задачи, типы задач, комментарии, CRUD, batch create/delete |
| `cashInsApi()` | `cashin` | приходные ордера, metadata/states, CRUD, batch |
| `cashOutsApi()` | `cashout` | расходные ордера, metadata/states, CRUD, batch |
| `commissionReportInsApi()` | `commissionreportin` | полученные отчеты комиссионера, позиции/возвраты, metadata/states |
| `commissionReportOutsApi()` | `commissionreportout` | выданные отчеты комиссионера, позиции, файлы, metadata/states |
| `customerOrdersApi()` | `customerorder` | заказы покупателя, позиции, заметки, metadata/states |
| `demandsApi()` | `demand` | отгрузки, позиции, metadata/states |
| `emissionOrdersApi()` | `emissionorder` | заказы на эмиссию, позиции |
| `entersApi()` | `enter` | оприходования, позиции, файлы, metadata/states |
| `factureInsApi()` | `facturein` | полученные счета-фактуры, metadata/states |
| `factureOutsApi()` | `factureout` | выданные счета-фактуры, metadata/states |
| `internalOrdersApi()` | `internalorder` | внутренние заказы, позиции, metadata/states |
| `inventoriesApi()` | `inventory` | инвентаризации, позиции, файлы, metadata/states, recalculation RPC |
| `invoiceInsApi()` | `invoicein` | счета поставщика, позиции, файлы, metadata/states |
| `invoiceOutsApi()` | `invoiceout` | счета покупателю, позиции, файлы, metadata/states |
| `lossesApi()` | `loss` | списания, позиции, metadata/states |
| `movesApi()` | `move` | перемещения, позиции, файлы, metadata/states |
| `paymentInsApi()` | `paymentin` | входящие платежи, файлы, metadata/states |
| `paymentOutsApi()` | `paymentout` | исходящие платежи, файлы, metadata/states |
| `prepaymentReturnsApi()` | `prepaymentreturn` | возвраты предоплат, позиции, metadata/states |
| `prepaymentsApi()` | `prepayment` | metadata attributes предоплат |
| `processingOrdersApi()` | `processingorder` | заказы на производство, позиции, файлы, metadata/states |
| `processingsApi()` | `processing` | техоперации, материалы, продукты, файлы, metadata/states |
| `productionTasksApi()` | `productiontask` | metadata attributes производственных заданий |
| `purchaseOrdersApi()` | `purchaseorder` | заказы поставщику, позиции, заметки, metadata/states |
| `purchaseReturnsApi()` | `purchasereturn` | возвраты поставщику, позиции, файлы, metadata/states |
| `retailDemandsApi()` | `retaildemand` | розничные продажи, позиции, metadata/states |
| `retailDrawerCashInsApi()` | `retaildrawercashin` | внесения денег в кассу, файлы, metadata/states |
| `retailDrawerCashOutsApi()` | `retaildrawercashout` | выплаты денег из кассы, файлы, metadata/states |
| `retailSalesReturnsApi()` | `retailsalesreturn` | розничные возвраты, позиции, metadata/states |
| `retailShiftsApi()` | `retailshift` | розничные смены, metadata |
| `salesReturnsApi()` | `salesreturn` | возвраты покупателя, позиции, metadata/states |
| `suppliesApi()` | `supply` | приемки, позиции, файлы, metadata/states |

Фильтры лежат внутри своей группы, например `PkmStudio\MoySkladClient\Api\Dictionaries\Products\Filters\ProductFilter`. Они явно описывают частые поля из документации МойСклад и оставляют `where($field, $operator, $value)` для редких условий и новых полей API.

```php
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\Filters\CounterpartyFilter;

$counterparties = MoySkladClient::counterpartiesApi()->getCounterparties(
    filter: CounterpartyFilter::make()
        ->name('ООО Радуга')
        ->inn('125152124152')
        ->archived(false),
);
```

## Legacy endpoints

Старые endpoint accessors и низкоуровневые `get/post/put/patch/delete` методы помечены `@deprecated`. Они временно оставлены, чтобы не сломать существующие интеграции.

| Accessor | Entity | Методы |
|---|---|---|
| `products()` | `product` | `findByArticle`, `findByExternalCode`, `create`, `updateById`, `archiveById`, `deleteById`, `productMeta` |
| `bundles()` | `bundle` | `findById`, `findByArticle`, `create`, `updateById`, `archiveById`, `deleteById` |
| `productFolders()` | `productfolder` | `findByName`, `findByNameAndParent`, `create`, `ensureByName`, `ensurePath`, `findById`, `containsProduct` |
| `counterparties()` | `counterparty` | `findByName` |
| `customerOrders()` | `customerorder` | `iterateByPeriod`, `getPositions`, `findByExternalCode`, `create`, `findStateByName`, `updateState` |

Целевой путь миграции: новые сценарии писать через `*Api()` и DTO, legacy endpoints постепенно переписывать поверх DTO API или удалить после миграции потребителей.

## Cache

GET cache выключен по умолчанию. Если `moysklad-client.cache.enabled=true`, кешируются только успешные JSON `GET` ответы. Ключ включает hash токена, HTTP method, URI, query и response mode.

`POST`, `PUT`, `PATCH` и `DELETE` инвалидируют entity-level tags, если выбранный Laravel cache store поддерживает tags. Store без tags продолжит работать, но автоматической инвалидации связанных GET cache entries не будет.

## Circuit breaker

Два независимых breaker защищают аккаунт и queue workers:

- `auth`: открывается на `401`, блокирует запросы на `circuit.auth_ttl` секунд;
- `server`: открывается после `circuit.server_threshold` последовательных `5xx`, блокирует на `circuit.server_ttl` секунд.

Пока breaker открыт, вызов сразу выбрасывает `MoySkladApiDisabledException`, без HTTP-запроса к МойСклад.

`MoySkladCircuitBreaker` вызывает `MoySkladNotifierInterface::notify()` при открытии breaker. По умолчанию привязан no-op `NullMoySkladNotifier`; приложение может заменить binding на Telegram, Slack, email или другой notifier.

```php
$this->app->bind(MoySkladNotifierInterface::class, TelegramMoySkladNotifier::class);
```

## Rate limiting

Пакет использует три уровня защиты:

1. Proactive backoff: если `X-RateLimit-Remaining` опускается до `rate_limit.remaining_threshold` или ниже, клиент спит `X-Lognex-Retry-After` миллисекунд.
2. Account request rate: каждый запрос проходит через `Redis::throttle(...)->allow(rate_limit.redis_requests)->every(rate_limit.redis_window)`.
3. Local concurrency guard: каждый запрос проходит через два `Redis::funnel()` guard: account-level и user-level.

Перед отправкой JSON transport проверяет payload: массивы больше `payload.max_array_items` и bodies больше `payload.max_bytes` отклоняются локально с `MoySkladException`.

## Queue middleware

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

Когда circuit breaker открыт, middleware releases job с рекомендованной задержкой. Важно: остальные исключения middleware логирует и проглатывает, задача считается обработанной. Если приложению нужны retry/failed_jobs для таких ошибок, это поведение нужно изменить перед production-использованием.

## События

Каждый реальный запрос dispatch-ит ровно одно событие:

- `PkmStudio\MoySkladClient\Events\MoySkladRequestSucceeded`: `method`, `uri`, `response`;
- `PkmStudio\MoySkladClient\Events\MoySkladRequestFailed`: `method`, `uri`, `exception`.

Пакет не регистрирует listeners. События являются extension point для метрик, alerting, audit log или ручного fallback.

```php
use PkmStudio\MoySkladClient\Events\MoySkladRequestFailed;

Event::listen(MoySkladRequestFailed::class, function (MoySkladRequestFailed $event): void {
    Log::warning("MoySklad {$event->method} {$event->uri} failed: {$event->exception->getMessage()}");
});
```

`NullMoySkladClient` эти события не отправляет.

## Тесты

```bash
composer install
vendor/bin/pest
```

Тесты используют `orchestra/testbench`, не требуют реальный аккаунт МойСклад и реальный Redis. HTTP и Redis guards фейкуются, чтобы retry, circuit breaker, transport, DTO serialization и endpoint routes проверялись детерминированно.

## Лицензия

Пакет распространяется под лицензией [MIT](LICENSE).
