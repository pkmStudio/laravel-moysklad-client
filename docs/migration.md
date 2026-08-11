# Миграция С Legacy Endpoints

Legacy accessors остаются для совместимости, но новый код лучше писать через DTO-first `*Api()`.

## Товар По Артикулу

Было:

```php
$product = MoySkladClient::products()->findByArticle('ABC-123');
```

Стало:

```php
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\Filters\ProductFilter;

$product = MoySkladClient::productsApi()->getProducts(
    limit: 1,
    filter: ProductFilter::make()->article('ABC-123'),
)->rows->all()[0] ?? null;
```

## Создание Товара

Было:

```php
$product = MoySkladClient::products()->create([
    'name' => 'Товар',
    'article' => 'ABC-123',
]);
```

Стало:

```php
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductDto;

$product = MoySkladClient::productsApi()->createProduct(new ProductDto(
    name: 'Товар',
    article: 'ABC-123',
));
```

## Когда Оставлять Legacy

Legacy допустим временно, если в приложении уже много array-based кода. Новый функционал лучше не добавлять в legacy: пишите thin application service поверх `*Api()`.
