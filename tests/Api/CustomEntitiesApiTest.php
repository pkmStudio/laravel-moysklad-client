<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\Contracts\CustomEntitiesApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\CustomEntitiesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs\CustomEntityDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs\CustomEntityElementDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs\CustomEntityElementListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs\CustomEntityMetadataDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\Filters\CustomEntityElementFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new CustomEntitiesApi($this->client);
});

it('supports custom entity lifecycle routes', function () {
    $this->client->willRespond('POST', 'entity/customentity', ['id' => 'metadata-1', 'name' => 'Бренды']);
    $this->client->willRespond('PUT', 'entity/customentity/metadata-1', ['id' => 'metadata-1', 'name' => 'Марки']);

    $created = $this->api->createCustomEntity(new CustomEntityDto(name: 'Бренды'));
    $updated = $this->api->updateCustomEntity('metadata-1', new CustomEntityDto(name: 'Марки'), expand: 'meta');
    $this->api->deleteCustomEntity('metadata-1');

    expect($created)->toBeInstanceOf(CustomEntityDto::class);
    expect($updated->name)->toBe('Марки');
    expect($this->client->calls)->toBe([
        ['method' => 'POST', 'uri' => 'entity/customentity', 'payload' => ['name' => 'Бренды']],
        ['method' => 'PUT', 'uri' => 'entity/customentity/metadata-1', 'payload' => ['name' => 'Марки']],
        ['method' => 'DELETE', 'uri' => 'entity/customentity/metadata-1', 'payload' => []],
    ]);
});

it('gets custom entity metadata', function () {
    $this->client->willRespond('GET', 'entity/customentity/metadata-1/metadata', [
        'meta' => ['href' => 'https://example.test/customentity/metadata-1/metadata', 'type' => 'customentitymetadata'],
        'entityMeta' => ['href' => 'https://example.test/customentity/metadata-1', 'type' => 'customentity'],
        'attributes' => [
            'rows' => [[
                'id' => 'attribute-1',
                'name' => 'Цвет',
                'type' => 'string',
                'required' => true,
            ]],
        ],
        'id' => 'metadata-1',
        'name' => 'Бренды',
        'createShared' => true,
    ]);

    $metadata = $this->api->getCustomEntityMetadata('metadata-1', expand: 'attributes');

    expect($metadata)->toBeInstanceOf(CustomEntityMetadataDto::class);
    expect($metadata->meta)->toBeInstanceOf(MetaDto::class);
    expect($metadata->attributes?->rows->all()[0]->name)->toBe('Цвет');
    expect($metadata->createShared)->toBeTrue();
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/customentity/metadata-1/metadata',
        'payload' => ['expand' => 'attributes'],
    ]);
});

it('gets custom entity elements using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/customentity/metadata-1', [
        'rows' => [[
            'id' => 'element-1',
            'name' => 'Nike',
            'code' => 'nike',
            'externalCode' => 'brand-nike',
        ]],
    ]);

    $result = $this->api->getCustomEntityElements(
        'metadata-1',
        filter: CustomEntityElementFilter::make()->nameContains('Nik')->externalCode('brand-nike'),
    );

    expect($result)->toBeInstanceOf(CustomEntityElementListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(CustomEntityElementDto::class);
    expect($result->rows->all()[0]->code)->toBe('nike');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/customentity/metadata-1',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name~Nik;externalCode=brand-nike'],
    ]);
});

it('hydrates the custom entity element dto shape without losing unknown fields', function () {
    $element = CustomEntityElementDto::fromArray([
        'id' => 'element-1',
        'accountId' => 'account-1',
        'updated' => '2026-07-23 12:00:00.000',
        'name' => 'Nike',
        'code' => 'nike',
        'description' => 'Производитель',
        'externalCode' => 'brand-nike',
        'attributes' => [['id' => 'attribute-1', 'value' => 'спорт']],
        'owner' => ['meta' => ['href' => 'https://example.test/employee-1', 'type' => 'employee']],
        'shared' => true,
        'group' => ['meta' => ['href' => 'https://example.test/group-1', 'type' => 'group']],
        'unknownField' => 'kept',
    ]);

    expect($element->attributes[0]['value'])->toBe('спорт');
    expect($element->owner['meta']['type'])->toBe('employee');
    expect($element->shared)->toBeTrue();
    expect($element->toArray()['unknownField'])->toBe('kept');
});

it('supports custom entity element lifecycle routes', function () {
    $this->client->willRespond('POST', 'entity/customentity/metadata-1', ['id' => 'element-1', 'name' => 'Nike']);
    $this->client->willRespond('GET', 'entity/customentity/metadata-1/element-1', ['id' => 'element-1', 'name' => 'Nike']);
    $this->client->willRespond('PUT', 'entity/customentity/metadata-1/element-1', ['id' => 'element-1', 'name' => 'Adidas']);

    $created = $this->api->createCustomEntityElement('metadata-1', new CustomEntityElementDto(name: 'Nike'));
    $found = $this->api->getCustomEntityElementById('metadata-1', 'element-1', expand: 'attributes');
    $updated = $this->api->updateCustomEntityElement(
        'metadata-1',
        'element-1',
        new CustomEntityElementDto(name: 'Adidas'),
    );
    $this->api->deleteCustomEntityElement('metadata-1', 'element-1');

    expect($created)->toBeInstanceOf(CustomEntityElementDto::class);
    expect($found->name)->toBe('Nike');
    expect($updated->name)->toBe('Adidas');
    expect($this->client->calls)->toBe([
        ['method' => 'POST', 'uri' => 'entity/customentity/metadata-1', 'payload' => ['name' => 'Nike']],
        ['method' => 'GET', 'uri' => 'entity/customentity/metadata-1/element-1', 'payload' => ['expand' => 'attributes']],
        ['method' => 'PUT', 'uri' => 'entity/customentity/metadata-1/element-1', 'payload' => ['name' => 'Adidas']],
        ['method' => 'DELETE', 'uri' => 'entity/customentity/metadata-1/element-1', 'payload' => []],
    ]);
});

it('exposes custom entities api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->customEntitiesApi())->toBeInstanceOf(CustomEntitiesApi::class);
    expect($sdk->customEntitiesApi())->toBeInstanceOf(CustomEntitiesApiInterface::class);
});
