# Документация MoySklad Client SDK

Этот раздел объясняет, как пользоваться SDK как Laravel-friendly оберткой над Remap 1.2, а не только как набором сгенерированных методов.

## Оглавление

- [Быстрый старт](getting-started.md) - установка, DI/facade, первый товар.
- [Основные концепции](concepts.md) - DTO, `meta`, фильтры, списки, pagination, `expand`, `fields`, batch и файлы.
- [Документы](documents.md) - заказ покупателя, позиции, статусы, файлы и важные правила update.
- [API index](api-index.md) - какие accessor-методы есть и к каким разделам Remap они относятся.
- [Архитектура](architecture.md) - как разложены `Api`, `DTOs`, `Filters`, `Contracts`, transport и legacy.
- [Transport](transport.md) - retry, optional Redis guards, cache, circuit breaker, queue middleware и events.
- [Миграция](migration.md) - как переходить со старых `products()`/`customerOrders()` на DTO-first `*Api()`.

## Официальные Источники

- [Remap 1.2](https://dev.moysklad.ru/doc/api/remap/1.2/)
- [Meta](https://dev.moysklad.ru/doc/api/remap/1.2/#/workbook/workbook-meta)
- [Filter, paging, search, sort](https://dev.moysklad.ru/doc/api/remap/1.2/#/workbook/workbook-filter-paging-search-sort)
- [Expand](https://dev.moysklad.ru/doc/api/remap/1.2/#/workbook/workbook-expand)
- [Files](https://dev.moysklad.ru/doc/api/remap/1.2/#/workbook/workbook-files)
- [Ограничения](https://dev.moysklad.ru/doc/api/remap/1.2/#/restrictions)
- [Товар](https://dev.moysklad.ru/doc/api/remap/1.2/#/dictionaries/product)
- [Контрагент](https://dev.moysklad.ru/doc/api/remap/1.2/#/dictionaries/counterparty)
- [Заказ покупателя](https://dev.moysklad.ru/doc/api/remap/1.2/#/documents/customerOrder)
- [OpenAPI specification](https://github.com/moysklad/api-remap-1.2-openapi-specification)

## Как Читать SDK

В большинстве случаев схема такая:

```php
$list = MoySkladClient::productsApi()->getProducts(limit: 100, offset: 0);

foreach ($list->rows as $product) {
    // $product is ProductDto
}
```

Имена методов берутся из `operationId` OpenAPI. DTO лежат рядом с API-группой:

- `src/Api/Dictionaries/Products/ProductsApi.php`
- `src/Api/Dictionaries/Products/DTOs/ProductDto.php`
- `src/Api/Dictionaries/Products/Filters/ProductFilter.php`
- `src/Api/Dictionaries/Products/Contracts/ProductsApiInterface.php`, если для группы уже есть extension contract.

Новые поля Remap, которых еще нет в явном constructor DTO, не теряются: они сохраняются в `additionalProperties` и выходят через `toArray()`.
