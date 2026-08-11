<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\AssortmentsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\Contracts\AssortmentsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs\AssortmentBarcodeRulesDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs\AssortmentDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs\AssortmentListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs\AssortmentSettingsDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs\AssortmentUniqueCodeRulesDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\Filters\AssortmentFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new AssortmentsApi($this->client);
});

it('gets assortment using a typed filter and assortment modes', function () {
    $this->client->willRespond('GET', 'entity/assortment', [
        'rows' => [
            [
                'id' => 'assortment-1',
                'name' => 'Диван',
                'meta' => ['type' => 'product'],
                'stock' => 10,
                'quantity' => 8,
            ],
        ],
    ]);

    $result = $this->api->getAssortment(
        limit: 100,
        filter: AssortmentFilter::make()->nameContains('див')->archived(false)->type('product'),
        expand: 'images',
        groupBy: 'variant',
        stockMode: 'positiveOnly',
        quantityMode: 'nonEmpty',
    );

    expect($result)->toBeInstanceOf(AssortmentListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(AssortmentDto::class);
    expect($result->rows->all()[0]->stock)->toBe(10.0);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/assortment',
        'payload' => [
            'limit' => 100,
            'offset' => 0,
            'filter' => 'name~див;archived=false;type=product',
            'expand' => 'images',
            'groupBy' => 'variant',
            'stockMode' => 'positiveOnly',
            'quantityMode' => 'nonEmpty',
        ],
    ]);
});

it('hydrates assortment dto without losing concrete entity fields', function () {
    $assortment = AssortmentDto::fromArray([
        'name' => 'Красный',
        'code' => 'red',
        'article' => 'RED-1',
        'pathName' => 'Одежда/Футболки',
        'stock' => 5.5,
        'reserve' => 1,
        'inTransit' => 2,
        'quantity' => 4.5,
        'productFolder' => ['meta' => ['href' => 'https://example.test/folder-1']],
        'barcodes' => [['ean13' => '2000000000001']],
        'characteristics' => [['name' => 'Цвет', 'value' => 'Красный']],
        'components' => ['rows' => [['quantity' => 1]]],
        'customEntityField' => 'kept',
    ]);

    expect($assortment->name)->toBe('Красный');
    expect($assortment->article)->toBe('RED-1');
    expect($assortment->stock)->toBe(5.5);
    expect($assortment->quantity)->toBe(4.5);
    expect($assortment->productFolder['meta']['href'])->toBe('https://example.test/folder-1');
    expect($assortment->toArray()['customEntityField'])->toBe('kept');
});

it('deletes assortment positions in batch', function () {
    $this->client->willRespond('POST', 'entity/assortment/delete', [
        ['meta' => ['href' => 'https://example.test/product-1', 'type' => 'product']],
    ]);

    $deleted = $this->api->deleteAssortmentPositionsBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/product-1', type: 'product')),
    ]));

    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'POST',
        'uri' => 'entity/assortment/delete',
        'payload' => [
            ['meta' => ['href' => 'https://example.test/product-1', 'type' => 'product']],
        ],
    ]);
});

it('gets and updates assortment settings', function () {
    $this->client->willRespond('GET', 'entity/assortment/settings', [
        'barcodeRules' => ['fillEAN13Barcode' => true, 'weightBarcode' => false, 'weightBarcodePrefix' => 21],
        'uniqueCodeRules' => ['checkUniqueCode' => true, 'fillUniqueCode' => true],
        'createdShared' => false,
    ]);
    $this->client->willRespond('PUT', 'entity/assortment/settings', [
        'barcodeRules' => ['fillEAN13Barcode' => false],
        'uniqueCodeRules' => ['checkUniqueCode' => true],
        'createdShared' => true,
    ]);

    $settings = $this->api->getAssortmentSettings();
    $updated = $this->api->updateAssortmentSettings(new AssortmentSettingsDto(
        barcodeRules: new AssortmentBarcodeRulesDto(fillEAN13Barcode: false),
        uniqueCodeRules: new AssortmentUniqueCodeRulesDto(checkUniqueCode: true),
        createdShared: true,
    ));

    expect($settings)->toBeInstanceOf(AssortmentSettingsDto::class);
    expect($settings->barcodeRules)->toBeInstanceOf(AssortmentBarcodeRulesDto::class);
    expect($settings->uniqueCodeRules)->toBeInstanceOf(AssortmentUniqueCodeRulesDto::class);
    expect($settings->barcodeRules?->weightBarcodePrefix)->toBe(21);
    expect($updated->createdShared)->toBeTrue();
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/assortment/settings', 'payload' => []],
        [
            'method' => 'PUT',
            'uri' => 'entity/assortment/settings',
            'payload' => [
                'barcodeRules' => ['fillEAN13Barcode' => false],
                'uniqueCodeRules' => ['checkUniqueCode' => true],
                'createdShared' => true,
            ],
        ],
    ]);
});

it('exposes assortments api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->assortmentsApi())->toBeInstanceOf(AssortmentsApi::class);
    expect($sdk->assortmentsApi())->toBeInstanceOf(AssortmentsApiInterface::class);
});
