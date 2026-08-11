# Основные Концепции

## DTO

DTO повторяют схемы Remap 1.2 и показывают пользователю, какие поля можно передать в конкретный route.

```php
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductDto;

$dto = new ProductDto(
    name: 'Тормозные колодки',
    article: 'ABC-123',
    externalCode: 'catalog:42',
);
```

Если API вернул новое поле, которого еще нет в constructor, оно сохранится и попадет в `toArray()`:

```php
$product = ProductDto::fromArray([
    'name' => 'Товар',
    'newFieldFromRemap' => 'value',
]);

$product->toArray()['newFieldFromRemap']; // value
```

## Meta-Ссылки

Связи в Remap почти всегда передаются как объект с ключом `meta`. В SDK такие поля пока чаще представлены как `array<string, mixed>`, потому что один и тот же slot может ссылаться на разные сущности.

```php
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;

function remapRef(string $entity, string $id): array
{
    $baseUrl = config('moysklad-client.base_url', 'https://api.moysklad.ru/api/remap/1.2');

    return [
        'meta' => (new MetaDto(
            href: "{$baseUrl}/entity/{$entity}/{$id}",
            type: $entity,
            mediaType: 'application/json',
        ))->toArray(),
    ];
}
```

Официально: [Meta](https://dev.moysklad.ru/doc/api/remap/1.2/#/workbook/workbook-meta).

## Фильтры

Для частых фильтров есть typed builders. Для редких или новых полей используйте `where()`.
Typed builders не дают собрать неоднозначное условие с `;` или переносами в значении. Если нужен полностью ручной Remap filter, передайте готовую строку в параметр `filter`.

```php
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\Filters\ProductFilter;

$products = MoySkladClient::productsApi()->getProducts(
    filter: ProductFilter::make()
        ->article('ABC-123')
        ->archived(false)
        ->where('updated', '>', '2026-01-01 00:00:00'),
);
```

Официально: [фильтрация, листание, поиск и сортировка](https://dev.moysklad.ru/doc/api/remap/1.2/#/workbook/workbook-filter-paging-search-sort).

## Pagination

Все list DTO имеют `meta` и `rows`. Remap ограничивает `limit` диапазоном `1..1000`.

```php
$offset = 0;
$limit = 1000;

do {
    $page = MoySkladClient::productsApi()->getProducts(limit: $limit, offset: $offset);

    foreach ($page->rows as $product) {
        // обработка ProductDto
    }

    $received = count($page->rows);
    $offset += $limit;
} while ($received === $limit);
```

## Expand И Fields

`expand` раскрывает meta-ссылки в полноценные объекты. По официальной документации expand применяется только при `limit <= 100`, максимальная глубина вложенности - `3`.

SDK валидирует эти ограничения до HTTP-запроса:

- `limit` и `offset` не могут быть отрицательными;
- при `expand` или `fields` значение `limit` должно быть не больше `100`;
- глубина каждого пути в `expand` не больше `3`;
- `fields` принимает одно поле за раз.

```php
$orders = MoySkladClient::customerOrdersApi()->getCustomerOrderList(
    limit: 100,
    expand: 'positions,agent,organization,state',
    fields: 'id',
);
```

Официально: [expand](https://dev.moysklad.ru/doc/api/remap/1.2/#/workbook/workbook-expand).

## Batch

Batch payload передается как `MoySkladDtoCollection`. Обычный лимит Remap для batch - `1000` элементов.

```php
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductDto;

$created = MoySkladClient::productsApi()->createProductsBatch(new MoySkladDtoCollection([
    new ProductDto(name: 'Товар 1', article: 'SKU-1'),
    new ProductDto(name: 'Товар 2', article: 'SKU-2'),
]));
```

Batch-ответы Remap могут быть частично успешными. Успешные строки гидратируются в целевой DTO, строки с ошибками остаются как `BatchResultDto`; для batch удаления используется `DeleteRowResultDto`, для batch статусов - `StateRowResultDto`.

## Файлы

Файлы загружаются через `FileUploadDto`. Для file endpoints Remap принимает массив файлов, поэтому SDK использует `MoySkladDtoCollection<FileUploadDto>`.

```php
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

$content = file_get_contents(storage_path('app/invoice.pdf'));

if ($content === false) {
    throw new RuntimeException('Не удалось прочитать файл.');
}

$uploaded = MoySkladClient::suppliesApi()->addSupplyFiles('supply-id', new MoySkladDtoCollection([
    new FileUploadDto(
        filename: 'invoice.pdf',
        content: base64_encode($content),
    ),
]));
```

Официально: [files](https://dev.moysklad.ru/doc/api/remap/1.2/#/workbook/workbook-files).
