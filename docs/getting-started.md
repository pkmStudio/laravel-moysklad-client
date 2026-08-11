# Быстрый Старт

## Facade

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

Официально по товарам: [Товар](https://dev.moysklad.ru/doc/api/remap/1.2/#/dictionaries/product).

## Dependency Injection

```php
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\CounterpartyDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\Filters\CounterpartyFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;

final readonly class CounterpartySyncService
{
    public function __construct(
        private MoySkladClientSdk $moySklad,
    ) {}

    public function findOrCreate(string $name, string $inn): CounterpartyDto
    {
        $existing = $this->moySklad->counterpartiesApi()->getCounterparties(
            limit: 1,
            filter: CounterpartyFilter::make()->inn($inn)->archived(false),
        )->rows->all()[0] ?? null;

        return $existing ?? $this->moySklad->counterpartiesApi()->createCounterparty(new CounterpartyDto(
            name: $name,
            inn: $inn,
            companyType: 'legal',
        ));
    }
}
```

Официально по контрагентам: [Контрагент](https://dev.moysklad.ru/doc/api/remap/1.2/#/dictionaries/counterparty).

## Что Возвращают Методы

- `getProducts()` возвращает `ProductListDto`, внутри `rows` лежит `MoySkladDtoCollection<ProductDto>`.
- `getProductById()` возвращает `ProductDto`.
- `createProductsBatch()` возвращает `MoySkladDtoCollection<ProductDto>`.
- `deleteProduct()` возвращает `void`.

Тот же принцип используется в документах, справочниках, metadata, позициях и файлах.
