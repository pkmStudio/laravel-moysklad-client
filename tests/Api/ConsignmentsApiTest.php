<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\ConsignmentsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\Contracts\ConsignmentsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\DTOs\ConsignmentDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\DTOs\ConsignmentListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\Filters\ConsignmentFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ConsignmentsApi($this->client);
});

it('gets consignments using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/consignment', [
        'rows' => [['id' => 'consignment-1', 'label' => 'Партия 1', 'name' => 'Товар / Партия 1']],
    ]);

    $result = $this->api->getConsignments(
        filter: ConsignmentFilter::make()->label('Партия 1')->archived(false),
    );

    expect($result)->toBeInstanceOf(ConsignmentListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ConsignmentDto::class);
    expect($result->rows->all()[0]->label)->toBe('Партия 1');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/consignment',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'label=Партия 1;archived=false'],
    ]);
});

it('hydrates the consignment dto shape without losing unknown fields', function () {
    $consignment = ConsignmentDto::fromArray([
        'label' => 'Партия 1',
        'expiryDate' => '2027-01-01 00:00:00',
        'barcodes' => [['ean13' => '2000000000000']],
        'assortment' => ['meta' => ['href' => 'https://example.test/product', 'type' => 'product']],
        'unknownField' => 'kept',
    ]);

    expect($consignment->expiryDate)->toBe('2027-01-01 00:00:00');
    expect($consignment->barcodes[0]['ean13'])->toBe('2000000000000');
    expect($consignment->toArray()['unknownField'])->toBe('kept');
});

it('supports consignment crud routes', function () {
    $this->client->willRespond('GET', 'entity/consignment/consignment-1', ['id' => 'consignment-1', 'label' => 'Партия 1']);
    $this->client->willRespond('POST', 'entity/consignment', ['id' => 'consignment-1', 'label' => 'Партия 1']);
    $this->client->willRespond('PUT', 'entity/consignment/consignment-1', ['id' => 'consignment-1', 'label' => 'Партия 2']);

    $found = $this->api->getConsignmentById('consignment-1');
    $created = $this->api->createConsignment(new ConsignmentDto(label: 'Партия 1'));
    $updated = $this->api->updateConsignment('consignment-1', new ConsignmentDto(label: 'Партия 2'));
    $this->api->deleteConsignment('consignment-1');

    expect($found)->toBeInstanceOf(ConsignmentDto::class);
    expect($created->label)->toBe('Партия 1');
    expect($updated->label)->toBe('Партия 2');
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/consignment/consignment-1', 'payload' => []],
        ['method' => 'POST', 'uri' => 'entity/consignment', 'payload' => ['label' => 'Партия 1']],
        ['method' => 'PUT', 'uri' => 'entity/consignment/consignment-1', 'payload' => ['label' => 'Партия 2']],
        ['method' => 'DELETE', 'uri' => 'entity/consignment/consignment-1', 'payload' => []],
    ]);
});

it('supports consignment batch routes', function () {
    $this->client->willRespond('POST', 'entity/consignment/batch', [
        ['id' => 'consignment-1', 'label' => 'Партия 1'],
    ]);
    $this->client->willRespond('POST', 'entity/consignment/delete', [
        ['meta' => ['href' => 'https://example.test/consignment-1', 'type' => 'consignment']],
    ]);

    $created = $this->api->createConsignmentsBatch(new MoySkladDtoCollection([
        new ConsignmentDto(label: 'Партия 1'),
    ]));
    $deleted = $this->api->deleteConsignmentsBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/consignment-1', type: 'consignment')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(ConsignmentDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('supports consignment metadata attribute routes', function () {
    $this->client->willRespond('GET', 'entity/consignment/metadata', [
        'attributes' => [['id' => 'attr-1', 'name' => 'Сорт']],
    ]);
    $this->client->willRespond('GET', 'entity/consignment/metadata/attributes', [
        'rows' => [['id' => 'attr-1', 'name' => 'Сорт']],
    ]);
    $this->client->willRespond('POST', 'entity/consignment/metadata/attributes', ['id' => 'attr-1', 'name' => 'Сорт']);
    $this->client->willRespond('GET', 'entity/consignment/metadata/attributes/attr-1', ['id' => 'attr-1', 'name' => 'Сорт']);
    $this->client->willRespond('PUT', 'entity/consignment/metadata/attributes/attr-1', ['id' => 'attr-1', 'name' => 'Сорт 2']);

    $metadata = $this->api->getConsignmentMetadata();
    $attributes = $this->api->getConsignmentMetadataAttributes();
    $created = $this->api->createConsignmentMetadataAttribute(new AttributeMetaInfoDto(name: 'Сорт', type: 'string'));
    $found = $this->api->getConsignmentMetadataAttributeById('attr-1');
    $updated = $this->api->updateConsignmentMetadataAttribute('attr-1', new AttributeMetaInfoDto(name: 'Сорт 2'));
    $this->api->deleteConsignmentMetadataAttribute('attr-1');

    expect($metadata)->toBeInstanceOf(MetadataDto::class);
    expect($attributes)->toBeInstanceOf(AttributeMetaInfoListDto::class);
    expect($created->name)->toBe('Сорт');
    expect($found->id)->toBe('attr-1');
    expect($updated->name)->toBe('Сорт 2');
});

it('exposes consignments api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->consignmentsApi())->toBeInstanceOf(ConsignmentsApi::class);
    expect($sdk->consignmentsApi())->toBeInstanceOf(ConsignmentsApiInterface::class);
});
