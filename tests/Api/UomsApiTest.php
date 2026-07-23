<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\Uoms\UomsApi;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Uoms\DTOs\UomDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Uoms\DTOs\UomListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Uoms\Filters\UomFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new UomsApi($this->client);
});

it('gets uoms using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/uom', [
        'rows' => [['id' => 'uom-1', 'name' => 'шт']],
    ]);

    $result = $this->api->getUoms(
        filter: UomFilter::make()->name('шт')->shared(true),
    );

    expect($result)->toBeInstanceOf(UomListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(UomDto::class);
    expect($result->rows->all()[0]->name)->toBe('шт');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/uom',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=шт;shared=true'],
    ]);
});

it('hydrates the uom dto shape without losing unknown fields', function () {
    $uom = UomDto::fromArray([
        'name' => 'шт',
        'code' => '796',
        'description' => 'Штука',
        'shared' => true,
        'unknownField' => 'kept',
    ]);

    expect($uom->description)->toBe('Штука');
    expect($uom->shared)->toBeTrue();
    expect($uom->toArray()['unknownField'])->toBe('kept');
});

it('supports uom crud routes', function () {
    $this->client->willRespond('GET', 'entity/uom/uom-1', ['id' => 'uom-1', 'name' => 'шт']);
    $this->client->willRespond('POST', 'entity/uom', ['id' => 'uom-1', 'name' => 'шт']);
    $this->client->willRespond('PUT', 'entity/uom/uom-1', ['id' => 'uom-1', 'shared' => true]);

    $found = $this->api->getUomById('uom-1');
    $created = $this->api->createUom(new UomDto(name: 'шт', code: '796'));
    $updated = $this->api->updateUom('uom-1', new UomDto(shared: true));
    $this->api->deleteUom('uom-1');

    expect($found)->toBeInstanceOf(UomDto::class);
    expect($created->name)->toBe('шт');
    expect($updated->shared)->toBeTrue();
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/uom/uom-1', 'payload' => []],
        ['method' => 'POST', 'uri' => 'entity/uom', 'payload' => ['name' => 'шт', 'code' => '796']],
        ['method' => 'PUT', 'uri' => 'entity/uom/uom-1', 'payload' => ['shared' => true]],
        ['method' => 'DELETE', 'uri' => 'entity/uom/uom-1', 'payload' => []],
    ]);
});

it('supports uom batch routes', function () {
    $this->client->willRespond('POST', 'entity/uom/batch', [
        ['id' => 'uom-1', 'name' => 'шт'],
    ]);
    $this->client->willRespond('POST', 'entity/uom/delete', [
        ['meta' => ['href' => 'https://example.test/uom-1', 'type' => 'uom']],
    ]);

    $created = $this->api->createUomsBatch(new MoySkladDtoCollection([
        new UomDto(name: 'шт', code: '796'),
    ]));
    $deleted = $this->api->deleteUomsBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/uom-1', type: 'uom')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(UomDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('exposes uoms api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->uomsApi())->toBeInstanceOf(UomsApi::class);
});
