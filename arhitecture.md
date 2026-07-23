# Архитектура пакета

Дата фиксации: 2026-07-23.

## Цель

Сделать аналог официального `moysklad/remap-1.2-php-sdk`, но Laravel-friendly:

- публичная форма SDK должна повторять официальную SDK по названиям API-классов и методов;
- публичные сущности пакета называются DTO, а не `Model/*`, чтобы не конфликтовать по смыслу с Eloquent-моделями Laravel;
- транспорт должен быть нашим: Laravel HTTP client, config, events, Redis rate/concurrency limits, retry, circuit breaker, optional cache;
- пакет не должен зависеть от `OpenAPI\Client` напрямую;
- бизнес-маппинг Laravel-приложения в payload МойСклад не входит в пакет.

## Главный принцип

Публичный API пакета должен быть DTO-first.

Новые API-классы не должны принимать или возвращать plain arrays как основной контракт. Массивы допустимы только:

- внутри сериализации DTO перед отправкой JSON;
- внутри гидратации DTO из JSON-ответа;
- во временном legacy compatibility layer для старых `Endpoints/*`.

То есть пользователь работает так:

```php
use PkmStudio\MoySkladClient\Dictionaries\Products\DTOs\ProductDto;

$product = MoySkladClient::productsApi()->createProduct(new ProductDto(
    name: 'Brake pad set ABC-123',
    article: 'ABC-123',
));
```

а не так:

```php
MoySkladClient::productsApi()->createProduct([
    'name' => 'Brake pad set ABC-123',
]);
```

## Namespaces и файловая структура

Основная структура повторяет разделы OpenAPI-спецификации:

- `PkmStudio\MoySkladClient\Common\DTOs\*` - общие DTO, collections и shared payload objects.
- `PkmStudio\MoySkladClient\Dictionaries\{Group}\*Api` - API class справочника в корне группы.
- `PkmStudio\MoySkladClient\Dictionaries\{Group}\DTOs\*` - DTO и list DTO справочника.
- `PkmStudio\MoySkladClient\Dictionaries\{Group}\Filters\*` - filter builders справочника.
- `PkmStudio\MoySkladClient\Documents\{Group}\*Api` - будущий API class документа в корне группы.
- `PkmStudio\MoySkladClient\Documents\{Group}\DTOs\*` - будущие DTO, positions и metadata документа.
- `PkmStudio\MoySkladClient\Documents\{Group}\Filters\*` - будущие filter builders документа.
- `PkmStudio\MoySkladClient\Contracts\*` - публичные контракты расширения.
- `PkmStudio\MoySkladClient\Http\*` - transport и инфраструктура запросов.

Примеры:

- `PkmStudio\MoySkladClient\Dictionaries\Products\ProductsApi`
- `PkmStudio\MoySkladClient\Dictionaries\Products\DTOs\ProductDto`
- `PkmStudio\MoySkladClient\Dictionaries\Products\Filters\ProductFilter`
- `PkmStudio\MoySkladClient\Common\DTOs\MetaDto`

`PkmStudio\MoySkladClient\Endpoints\*` считается временным legacy layer. Новую полную поддержку роутов в него не добавлять.

## Имена методов

Имена методов в group API-классах должны повторять `operationId` OpenAPI и официальный SDK из `/home/user/projects/php-remap-1.2-sdk`, если эта группа там есть.

Пример для товаров:

- `ProductsApi::getProducts()`
- `ProductsApi::getProductById()`
- `ProductsApi::createProduct()`
- `ProductsApi::createProductsBatch()`
- `ProductsApi::updateProduct()`
- `ProductsApi::deleteProduct()`
- `ProductsApi::deleteProductsBatch()`
- `ProductsApi::getMetadata()`

Нельзя придумывать альтернативные имена вроде `list`, `find`, `create`, `updateById` для нового SDK-like слоя. Такие имена допустимы только в legacy wrappers.

## DTOs

Каждый DTO МойСклад должен реализовывать `MoySkladDtoInterface`:

```php
interface MoySkladDtoInterface
{
    public static function fromArray(array $data): static;

    public function toArray(): array;
}
```

Правила DTO:

- общие DTO живут в `src/Common/DTOs`;
- DTO конкретной группы живут в `src/Dictionaries/{Group}/DTOs` или `src/Documents/{Group}/DTOs`;
- имена DTO близки к официальному SDK, но имеют суффикс `Dto`: `ProductDto`, `ProductListDto`, `MetaDto`, `MetadataDto`, etc.;
- над каждым DTO должен быть PHPDoc-блок с коротким описанием схемы Remap 1.2 и основных данных, которые DTO хранит;
- DTO должны сохранять неизвестные поля в `additionalProperties`, чтобы не терять данные API;
- DTO сериализуются в JSON-ready структуру только внутри транспорта;
- list/batch ответы возвращаются как `MoySkladDtoCollection` или list DTO, а не как raw arrays.

## Transport

`MoySkladHttpClient` отвечает только за HTTP и инфраструктурные гарантии:

- Bearer auth;
- gzip;
- retry на `429`, внутренний код `1073`, `5xx`;
- учет `X-Lognex-Retry-After`;
- circuit breaker на `401` и серию `5xx`;
- events `MoySkladRequestSucceeded` / `MoySkladRequestFailed`;
- Redis rate limit;
- Redis concurrency limits;
- payload guards;
- optional GET cache.

`MoySkladRequest` должен хранить DTO payload, а не raw array. Технический JSON payload получается через внутреннюю сериализацию перед `Http::send()`.

## Extension Points

Инфраструктурные сервисы transport-слоя должны быть заменяемыми через Laravel container:

- `MoySkladRateLimiterInterface` - локальные rate/concurrency ограничения.
- `MoySkladCircuitBreakerInterface` - состояние circuit breaker.
- `MoySkladCacheRepositoryInterface` - cache transport-ответов и инвалидация.
- `MoySkladPayloadSerializerInterface` - сериализация DTO/collections в JSON-ready массивы.
- `MoySkladFilterInterface` - общий контракт filter builders.

Реализации по умолчанию регистрируются в `MoySkladClientServiceProvider`. Пользователь пакета может переопределить binding в своем service provider без изменения SDK-классов.

## Ограничения МойСклад

Пакет должен учитывать ограничения API:

- не более 45 запросов за 3 секунды от аккаунта;
- не более 5 параллельных запросов от одного пользователя;
- не более 20 параллельных запросов от аккаунта;
- не более 20 МБ данных в одном запросе;
- максимум 1000 элементов в массиве;
- обязательное gzip-сжатие;
- `expand` работает только при `limit <= 100`;
- максимальная вложенность `expand` - 3;
- `fields` принимает одно значение.

Эти правила должны быть реализованы в transport/query/payload infrastructure, а не вручную в каждом API-классе.

## Cache

Кеш - хорошая фича, но только опциональная.

Правила кеша:

- по умолчанию выключен;
- включается через `config/moysklad-client.php`;
- кешируются только успешные `GET` JSON-ответы;
- ключ кеша строится из account/token hash, method, uri, query, response mode;
- TTL задается глобально и может переопределяться по route/entity;
- write-запросы `POST`, `PUT`, `PATCH`, `DELETE` должны инвалидировать entity-level cache там, где Laravel cache store поддерживает tags;
- если cache store не поддерживает tags, пакет не должен падать, но должен документировать ограничение;
- cache layer не должен менять публичные сигнатуры group API-классов.

## OpenAPI SDK как источник истины

Локальная OpenAPI specification используется как source of truth. Локальный `/home/user/projects/php-remap-1.2-sdk` используется как справочник по naming/style там, где он покрывает группу.

Они нужны для:

- списка API-классов;
- списка методов;
- HTTP method/path;
- параметров;
- request/response DTO names.

## Route Manifest

Committed manifest маршрутов лежит в `resources/remap-1.2/routes.php` и строится командой:

```bash
php bin/build-remap-route-manifest.php /home/user/projects/api-remap-1.2-openapi-specification
```

Manifest индексирован по `operationId` и хранит method, path, group, path/query params, request/response schema и response mode. Доступ из кода идет через `MoySkladRouteRegistryInterface`; это точка для debug tooling, coverage tests и будущих generic helpers.

Manifest не заменяет ручные DTO-first API-классы. Публичный SDK по-прежнему должен состоять из явных group API methods и явных DTO.

Но код официального SDK напрямую не импортируется как зависимость, потому что нам нужен Laravel-friendly transport.

## Порядок добавления новых роутов

Для каждой группы API:

1. Сверить группу и методы с OpenAPI `src/paths/{section}/{group}`.
2. Сверить PHP SDK `docs/Api/*Api.md`, если эта группа там есть.
3. Добавить DTO в `src/Dictionaries/{Group}/DTOs` или `src/Documents/{Group}/DTOs`.
4. Общие DTO добавить в `src/Common/DTOs`.
5. Добавить API-класс в корень группы.
6. Методы назвать как `operationId` OpenAPI.
7. Использовать `MoySkladRequest` и `MoySkladHttpClient`.
8. Возвращать DTO/коллекции DTO.
9. Добавить тесты на:
   - method/path/query;
   - DTO payload serialization;
   - response hydration;
   - batch limits, если применимо.
10. Legacy `Endpoints/*` не расширять, только поддерживать до удаления.

## Текущее решение по совместимости

Старые методы `get/post/put/patch/delete` и `Endpoints/*` временно остаются, чтобы не сломать существующих потребителей, но должны быть помечены `@deprecated`.

Для старых array-based вызовов используется внутренний `RawMoySkladPayload`. Это не публичная модель SDK и не должно использоваться в новых group API-классах.
