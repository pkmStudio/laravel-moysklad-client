<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\Support\MoySkladQuery;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\Filters\ProductFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\ProductsApi;
use PkmStudio\MoySkladClient\Api\Documents\CustomerOrders\Filters\CustomerOrderFilter;
use PkmStudio\MoySkladClient\Exceptions\MoySkladException;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

it('normalizes query values from filters and removes empty values', function () {
    $query = MoySkladQuery::normalize([
        'limit' => 100,
        'offset' => 0,
        'filter' => new class implements Stringable
        {
            public function __toString(): string
            {
                return 'article=ABC-123';
            }
        },
        'search' => null,
        'order' => '',
    ]);

    expect($query)->toBe([
        'limit' => 100,
        'offset' => 0,
        'filter' => 'article=ABC-123',
    ]);
});

it('rejects invalid query pagination and projection parameters', function () {
    expect(fn () => MoySkladQuery::normalize(['limit' => -1]))
        ->toThrow(MoySkladException::class, 'limit не может быть отрицательным');

    expect(fn () => MoySkladQuery::normalize(['offset' => -1]))
        ->toThrow(MoySkladException::class, 'offset не может быть отрицательным');

    expect(fn () => MoySkladQuery::normalize(['limit' => 101, 'expand' => 'owner']))
        ->toThrow(MoySkladException::class, 'limit должен быть <= 100');

    expect(fn () => MoySkladQuery::normalize(['expand' => 'a.b.c.d']))
        ->toThrow(MoySkladException::class, 'глубина expand');

    expect(fn () => MoySkladQuery::normalize(['fields' => 'name,code']))
        ->toThrow(MoySkladException::class, 'fields должен содержать одно поле');
});

it('applies query validation inside API methods', function () {
    $api = new ProductsApi(new FakeMoySkladClient);

    expect(fn () => $api->getProducts(expand: 'productFolder'))
        ->toThrow(MoySkladException::class, 'limit должен быть <= 100');
});

it('validates batch size explicitly for helpers', function () {
    config(['moysklad-client.payload.max_array_items' => 1]);

    expect(fn () => MoySkladQuery::assertBatchSize(new MoySkladDtoCollection([
        new ProductDto(name: 'Один'),
        new ProductDto(name: 'Два'),
    ])))->toThrow(MoySkladException::class, 'batch payload содержит 2 элементов');
});

it('keeps typed filter builders from producing ambiguous Remap conditions', function () {
    expect((string) ProductFilter::make()->article('ABC-123')->archived(false))
        ->toBe('article=ABC-123;archived=false');

    expect(fn () => ProductFilter::make()->article('ABC;archived=false'))
        ->toThrow(MoySkladException::class, 'Значение filter содержит разделитель Remap');

    expect(fn () => CustomerOrderFilter::make()->stateName("Новый\nПроведен"))
        ->toThrow(MoySkladException::class, 'Значение filter содержит разделитель Remap');
});
