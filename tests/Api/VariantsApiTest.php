<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\ImageDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\ImageListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\Contracts\VariantsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantCharacteristicDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantCharacteristicListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantMetadataDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\Filters\VariantFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\VariantsApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new VariantsApi($this->client);
});

it('gets variants using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/variant', [
        'rows' => [['id' => 'variant-1', 'name' => 'Красный']],
    ]);

    $result = $this->api->getVariants(
        limit: 100,
        filter: VariantFilter::make()->name('Красный')->archived(false),
        fields: 'minimumStock',
    );

    expect($result)->toBeInstanceOf(VariantListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(VariantDto::class);
    expect($result->rows->all()[0]->name)->toBe('Красный');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/variant',
        'payload' => [
            'limit' => 100,
            'offset' => 0,
            'filter' => 'name=Красный;archived=false',
            'fields' => 'minimumStock',
        ],
    ]);
});

it('hydrates the variant dto shape without losing unknown fields', function () {
    $variant = VariantDto::fromArray([
        'name' => 'Красный',
        'code' => 'red',
        'externalCode' => 'variant:red',
        'archived' => false,
        'discountProhibited' => true,
        'product' => ['meta' => ['href' => 'https://example.test/product-1', 'type' => 'product']],
        'characteristics' => [['name' => 'Цвет', 'value' => 'Красный']],
        'salePrices' => [['value' => 1500]],
        'buyPrice' => ['value' => 1000],
        'minPrice' => ['value' => 1200],
        'barcodes' => [['ean13' => '2000000000001']],
        'packs' => [['id' => 'pack-1']],
        'images' => ['rows' => [['filename' => 'red.jpg']]],
        'minimumStock' => ['quantity' => 3],
        'things' => ['serial-1'],
        'unknownField' => 'kept',
    ]);

    expect($variant->name)->toBe('Красный');
    expect($variant->discountProhibited)->toBeTrue();
    expect($variant->product['meta']['type'])->toBe('product');
    expect($variant->images)->toBeInstanceOf(ImageListDto::class);
    expect($variant->images?->rows->all()[0])->toBeInstanceOf(ImageDto::class);
    expect($variant->toArray()['unknownField'])->toBe('kept');
});

it('supports variant crud routes', function () {
    $this->client->willRespond('GET', 'entity/variant/variant-1', ['id' => 'variant-1', 'name' => 'Красный']);
    $this->client->willRespond('POST', 'entity/variant', ['id' => 'variant-1', 'name' => 'Красный']);
    $this->client->willRespond('PUT', 'entity/variant/variant-1', ['id' => 'variant-1', 'archived' => true]);

    $found = $this->api->getVariantById('variant-1');
    $created = $this->api->createVariant(new VariantDto(name: 'Красный', code: 'red'));
    $updated = $this->api->updateVariant('variant-1', new VariantDto(archived: true));
    $this->api->deleteVariant('variant-1');

    expect($found)->toBeInstanceOf(VariantDto::class);
    expect($created->name)->toBe('Красный');
    expect($updated->archived)->toBeTrue();
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/variant/variant-1', 'payload' => []],
        ['method' => 'POST', 'uri' => 'entity/variant', 'payload' => ['name' => 'Красный', 'code' => 'red']],
        ['method' => 'PUT', 'uri' => 'entity/variant/variant-1', 'payload' => ['archived' => true]],
        ['method' => 'DELETE', 'uri' => 'entity/variant/variant-1', 'payload' => []],
    ]);
});

it('supports variant batch routes', function () {
    $this->client->willRespond('POST', 'entity/variant/batch', [
        ['id' => 'variant-1', 'name' => 'Красный'],
    ]);
    $this->client->willRespond('POST', 'entity/variant/delete', [
        ['meta' => ['href' => 'https://example.test/variant-1', 'type' => 'variant']],
    ]);

    $created = $this->api->createVariantsBatch(new MoySkladDtoCollection([
        new VariantDto(name: 'Красный', code: 'red'),
    ]));
    $deleted = $this->api->deleteVariantsBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/variant-1', type: 'variant')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(VariantDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('supports variant metadata and characteristic routes', function () {
    $this->client->willRespond('GET', 'entity/variant/metadata', [
        'characteristics' => [['id' => 'characteristic-1', 'name' => 'Цвет']],
    ]);
    $this->client->willRespond('GET', 'entity/variant/metadata/characteristics', [
        'rows' => [['id' => 'characteristic-1', 'name' => 'Цвет']],
    ]);
    $this->client->willRespond('GET', 'entity/variant/metadata/characteristics/characteristic-1', [
        'id' => 'characteristic-1',
        'name' => 'Цвет',
    ]);
    $this->client->willRespond('POST', 'entity/variant/metadata/characteristics', [
        'id' => 'characteristic-1',
        'name' => 'Цвет',
        'type' => 'string',
    ]);

    $metadata = $this->api->getVariantMetadata();
    $characteristics = $this->api->getVariantCharacteristics();
    $characteristic = $this->api->getVariantCharacteristicById('characteristic-1');
    $created = $this->api->createVariantCharacteristic(new VariantCharacteristicDto(name: 'Цвет', type: 'string'));

    expect($metadata)->toBeInstanceOf(VariantMetadataDto::class);
    expect($metadata->characteristics->all()[0])->toBeInstanceOf(VariantCharacteristicDto::class);
    expect($characteristics)->toBeInstanceOf(VariantCharacteristicListDto::class);
    expect($characteristics->rows->all()[0])->toBeInstanceOf(VariantCharacteristicDto::class);
    expect($characteristic->name)->toBe('Цвет');
    expect($created->type)->toBe('string');
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/variant/metadata', 'payload' => []],
        ['method' => 'GET', 'uri' => 'entity/variant/metadata/characteristics', 'payload' => []],
        ['method' => 'GET', 'uri' => 'entity/variant/metadata/characteristics/characteristic-1', 'payload' => []],
        ['method' => 'POST', 'uri' => 'entity/variant/metadata/characteristics', 'payload' => ['name' => 'Цвет', 'type' => 'string']],
    ]);
});

it('exposes variants api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->variantsApi())->toBeInstanceOf(VariantsApi::class);
    expect($sdk->variantsApi())->toBeInstanceOf(VariantsApiInterface::class);
});
