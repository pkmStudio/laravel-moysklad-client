# pkmstudio/moysklad-client

Laravel-friendly SDK для JSON API МойСклад Remap 1.2.

Пакет дает два слоя:

- `*Api()` - полный DTO-first SDK-слой, разложенный по разделам OpenAPI;
- legacy accessors вроде `products()` - временные удобные wrappers для старого array-based кода.

SDK ориентируется на официальную OpenAPI-спецификацию Remap 1.2. На 2026-08-11 закрыто `1141/1141` operationId из локального клона спеки.

## Документация

Главная документация вынесена в [docs/README.md](docs/README.md):

- [быстрый старт](docs/getting-started.md);
- [основные концепции DTO, meta, filters, expand, pagination, files](docs/concepts.md);
- [работа с документами и позициями](docs/documents.md);
- [индекс API-групп](docs/api-index.md);
- [архитектура SDK](docs/architecture.md);
- [transport, retry, cache, circuit breaker, events](docs/transport.md);
- [миграция с legacy endpoints](docs/migration.md).

Официальные источники:

- [документация Remap 1.2](https://dev.moysklad.ru/doc/api/remap/1.2/);
- [официальная OpenAPI-спецификация](https://github.com/moysklad/api-remap-1.2-openapi-specification);
- [официальный репозиторий документации](https://github.com/moysklad/api-remap-1.2-doc);
- [официальная PHP SDK](https://github.com/moysklad/php-remap-1.2-sdk).

## Требования

- PHP `^8.3 || ^8.4 || ^8.5`
- Laravel components `^12.0 || ^13.0`
- Redis опционален: нужен только для distributed rate/concurrency guards.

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

Минимальные env-переменные:

```dotenv
MOYSKLAD_ENABLED=true
MOYSKLAD_TOKEN=your-token
MOYSKLAD_BASE_URL=https://api.moysklad.ru/api/remap/1.2
MOYSKLAD_RATE_LIMIT_DRIVER=auto
```

Если `MOYSKLAD_ENABLED=false`, контейнер отдаст `NullMoySkladClient`: сетевых запросов не будет, read/write методы вернут пустые ответы.

## Быстрый Пример

```php
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\Filters\ProductFilter;
use PkmStudio\MoySkladClient\Facade\MoySkladClient;

$product = MoySkladClient::productsApi()->getProducts(
    limit: 1,
    filter: ProductFilter::make()->article('ABC-123'),
)->rows->all()[0] ?? null;

if ($product === null) {
    $product = MoySkladClient::productsApi()->createProduct(new ProductDto(
        name: 'Комплект колодок ABC-123',
        article: 'ABC-123',
        externalCode: 'catalog:42',
    ));
}
```

Больше примеров: [docs/getting-started.md](docs/getting-started.md).

## Проверка

```bash
./vendor/bin/pest
```

Для сверки покрытия с локальной OpenAPI-спецификацией:

```bash
REMAP_OPENAPI_SPEC_PATH=/path/to/api-remap-1.2-openapi-specification ./vendor/bin/pest tests/Api/OpenApiCoverageTest.php
```
