# Документы

Документы устроены одинаково: основной DTO документа, list DTO, позиции, metadata attributes/states, batch routes и иногда файлы/заметки.

## Заказ Покупателя С Позицией

```php
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderDto;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderPositionDto;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderPositionListDto;
use PkmStudio\MoySkladClient\Facade\MoySkladClient;

function ref(string $entity, string $id): array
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

$order = MoySkladClient::customerOrdersApi()->createCustomerOrder(new CustomerOrderDto(
    organization: ref('organization', $organizationId),
    agent: ref('counterparty', $counterpartyId),
    store: ref('store', $storeId),
    externalCode: 'order:100500',
    positions: new CustomerOrderPositionListDto(
        rows: new MoySkladDtoCollection([
            new CustomerOrderPositionDto(
                quantity: 2,
                price: 150000,
                assortment: ref('product', $productId),
            ),
        ]),
    ),
));
```

Официально: [заказ покупателя](https://dev.moysklad.ru/doc/api/remap/1.2/#/documents/customerOrder).

## Позиции Документа

Позиции можно создавать отдельно после создания документа.

```php
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\DTOs\CustomerOrderPositionDto;

$position = MoySkladClient::customerOrdersApi()->createCustomerOrderPosition(
    id: $orderId,
    customerOrderPosition: new CustomerOrderPositionDto(
        quantity: 1,
        price: 99000,
        assortment: ref('product', $productId),
    ),
);
```

Для списков позиций SDK возвращает `*PositionListDto`, а не одиночный DTO:

```php
$positions = MoySkladClient::customerOrdersApi()->getCustomerOrderPositions($orderId);

foreach ($positions->rows as $position) {
    // CustomerOrderPositionDto
}
```

## Важное Про Update

В Remap update документа с переданным `positions` заменяет состав позиций тем, что пришло в payload. Если нужно добавить одну позицию, используйте route позиций (`create...Position` или batch positions), а не `update...` всего документа.

## Статусы

Статусы документов живут в metadata. Обычно workflow такой:

```php
$metadata = MoySkladClient::customerOrdersApi()->getCustomerOrderMetadata();

$state = collect($metadata->states ?? [])
    ->first(static fn (array $state): bool => ($state['name'] ?? null) === 'Согласован');

MoySkladClient::customerOrdersApi()->updateCustomerOrder($orderId, new CustomerOrderDto(
    state: $state,
));
```

Если нужно жестко типизировать работу со статусами в приложении, лучше сделать свой application service поверх SDK: SDK не должен угадывать бизнес-названия статусов.

## Файлы Документов

Документные file endpoints используют `FileUploadDto` в коллекции и возвращают `FileDto` коллекцией. Получение файлов возвращает `FileListDto`.

```php
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

$uploaded = MoySkladClient::suppliesApi()->addSupplyFiles($supplyId, new MoySkladDtoCollection([
    new FileUploadDto(filename: 'invoice.pdf', content: $base64Content),
]));

$files = MoySkladClient::suppliesApi()->getSupplyFiles($supplyId);
```

Официально: [работа с файлами](https://dev.moysklad.ru/doc/api/remap/1.2/#/workbook/workbook-files).
