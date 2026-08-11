# Архитектура

## Слои

- `src/Api/Common` - общие DTO, коллекции, metadata, files.
- `src/Api/Dictionaries/{Group}` - справочники Remap.
- `src/Api/Documents/{Group}` - документы Remap.
- `src/Contracts` - публичные extension contracts транспортного и SDK-уровня.
- `src/Http` - transport, serializer, retry, cache, optional throttling, circuit breaker.
- `src/OpenApi` - route registry и tooling для manifest.
- `src/Legacy/Endpoints` - старый array-based слой, помеченный deprecated.

Внутри группы:

```text
src/Api/Dictionaries/Products/
  ProductsApi.php
  Contracts/
    ProductsApiInterface.php
  DTOs/
    ProductDto.php
    ProductListDto.php
  Filters/
    ProductFilter.php
```

API-класс остается в корне группы, потому что это главный entrypoint. DTO, filters и contracts лежат в подпапках, чтобы раздел не превращался в плоскую кучу классов.

## Почему `Api`, А Не `Endpoint`

`Endpoint` уже был занят legacy array-based слоем. Новый слой называется `Api`, потому что:

- он зеркалит OpenAPI/official SDK naming;
- методы возвращают DTO, а не массивы;
- `Endpoints` можно оставить как Laravel convenience wrappers поверх SDK.

## Extension Contracts

Там, где контракт уже добавлен, приложение может зависеть от `*ApiInterface` и подменять реализацию. Это нужно для расширений, декораторов, audit logging, domain-specific wrappers и тестов.

Оставшийся release-hardening пункт: довести отсутствующие interfaces у части dictionaries до единого вида.

## Transport

Все `*Api()` используют общий Laravel transport:

- bearer token;
- retry для `429`, rate-limit кода `1073` и `5xx`;
- Redis throttle/funnel;
- circuit breaker;
- optional GET cache;
- optional Redis rate/concurrency guards;
- события `MoySkladRequestSucceeded` и `MoySkladRequestFailed`.

SDK не должен содержать бизнес-логику приложения: upsert-стратегии, соответствие Eloquent-моделей Remap DTO и правила синхронизации должны жить выше.
