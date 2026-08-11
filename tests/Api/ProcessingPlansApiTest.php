<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\Contracts\ProcessingPlansApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanMaterialDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanMaterialListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanProductDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanProductListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanStageDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanStageListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\Filters\ProcessingPlanFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\ProcessingPlansApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ProcessingPlansApi($this->client);
});

it('gets processing plans using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/processingplan', [
        'rows' => [['id' => 'plan-1', 'name' => 'Техкарта', 'costDistributionType' => 'BY_PRICE']],
    ]);

    $result = $this->api->getProcessingPlans(
        limit: 100,
        filter: ProcessingPlanFilter::make()->name('Техкарта')->archived(false),
        expand: 'materials,products',
    );

    expect($result)->toBeInstanceOf(ProcessingPlanListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ProcessingPlanDto::class);
    expect($result->rows->all()[0]->costDistributionType)->toBe('BY_PRICE');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/processingplan',
        'payload' => [
            'limit' => 100,
            'offset' => 0,
            'filter' => 'name=Техкарта;archived=false',
            'expand' => 'materials,products',
        ],
    ]);
});

it('hydrates the processing plan dto shape without losing unknown fields', function () {
    $plan = ProcessingPlanDto::fromArray([
        'name' => 'Техкарта',
        'cost' => 1200.50,
        'processingProcess' => ['meta' => ['href' => 'https://example.test/process']],
        'materials' => ['rows' => [['id' => 'material-1', 'quantity' => 2.5]]],
        'products' => ['rows' => [['id' => 'product-1', 'quantity' => 1]]],
        'stages' => ['rows' => [['id' => 'stage-1', 'standardHour' => 3]]],
        'unknownField' => 'kept',
    ]);

    expect($plan->cost)->toBe(1200.50);
    expect($plan->processingProcess['meta']['href'])->toBe('https://example.test/process');
    expect($plan->materials?->rows->all()[0])->toBeInstanceOf(ProcessingPlanMaterialDto::class);
    expect($plan->products?->rows->all()[0])->toBeInstanceOf(ProcessingPlanProductDto::class);
    expect($plan->stages?->rows->all()[0])->toBeInstanceOf(ProcessingPlanStageDto::class);
    expect($plan->toArray()['unknownField'])->toBe('kept');
});

it('supports processing plan crud routes', function () {
    $this->client->willRespond('GET', 'entity/processingplan/plan-1', ['id' => 'plan-1', 'name' => 'Техкарта']);
    $this->client->willRespond('POST', 'entity/processingplan', ['id' => 'plan-1', 'name' => 'Техкарта']);
    $this->client->willRespond('PUT', 'entity/processingplan/plan-1', ['id' => 'plan-1', 'name' => 'Новая техкарта']);

    $found = $this->api->getProcessingPlanById('plan-1');
    $created = $this->api->createProcessingPlan(new ProcessingPlanDto(name: 'Техкарта'));
    $updated = $this->api->updateProcessingPlan('plan-1', new ProcessingPlanDto(name: 'Новая техкарта'));
    $this->api->deleteProcessingPlan('plan-1');

    expect($found)->toBeInstanceOf(ProcessingPlanDto::class);
    expect($created->name)->toBe('Техкарта');
    expect($updated->name)->toBe('Новая техкарта');
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/processingplan/plan-1', 'payload' => []],
        ['method' => 'POST', 'uri' => 'entity/processingplan', 'payload' => ['name' => 'Техкарта']],
        ['method' => 'PUT', 'uri' => 'entity/processingplan/plan-1', 'payload' => ['name' => 'Новая техкарта']],
        ['method' => 'DELETE', 'uri' => 'entity/processingplan/plan-1', 'payload' => []],
    ]);
});

it('supports processing plan batch routes', function () {
    $this->client->willRespond('POST', 'entity/processingplan/batch', [
        ['id' => 'plan-1', 'name' => 'Техкарта'],
    ]);
    $this->client->willRespond('POST', 'entity/processingplan/delete', [
        ['meta' => ['href' => 'https://example.test/plan-1', 'type' => 'processingplan']],
    ]);

    $created = $this->api->createProcessingPlanBatch(new MoySkladDtoCollection([
        new ProcessingPlanDto(name: 'Техкарта'),
    ]));
    $deleted = $this->api->deleteProcessingPlansBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/plan-1', type: 'processingplan')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(ProcessingPlanDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('supports processing plan metadata attribute routes', function () {
    $this->client->willRespond('GET', 'entity/processingplan/metadata', [
        'attributes' => [['id' => 'attr-1', 'name' => 'Тип']],
        'createShared' => true,
    ]);
    $this->client->willRespond('GET', 'entity/processingplan/metadata/attributes', [
        'rows' => [['id' => 'attr-1', 'name' => 'Тип']],
    ]);
    $this->client->willRespond('POST', 'entity/processingplan/metadata/attributes', [
        'id' => 'attr-1',
        'name' => 'Тип',
    ]);
    $this->client->willRespond('GET', 'entity/processingplan/metadata/attributes/attr-1', [
        'rows' => [['id' => 'attr-1', 'name' => 'Тип']],
    ]);
    $this->client->willRespond('PUT', 'entity/processingplan/metadata/attributes/attr-1', [
        'id' => 'attr-1',
        'name' => 'Тип 2',
    ]);

    $metadata = $this->api->getProcessingPlanMetadata();
    $attributes = $this->api->getProcessingPlanMetadataAttribute();
    $created = $this->api->createProcessingPlanMetadataAttribute(new AttributeMetaInfoDto(name: 'Тип', type: 'string'));
    $found = $this->api->getProcessingPlanMetadataAttributeById('attr-1');
    $updated = $this->api->updateProcessingPlanMetadataAttributeById('attr-1', new AttributeMetaInfoDto(name: 'Тип 2'));
    $this->api->deleteProcessingPlanMetadataAttributeById('attr-1');

    expect($metadata)->toBeInstanceOf(MetadataDto::class);
    expect($metadata->toArray()['createShared'])->toBeTrue();
    expect($attributes)->toBeInstanceOf(AttributeMetaInfoListDto::class);
    expect($created->name)->toBe('Тип');
    expect($found->rows->all()[0])->toBeInstanceOf(AttributeMetaInfoDto::class);
    expect($updated->name)->toBe('Тип 2');
    expect($this->client->calls)->toContain(
        ['method' => 'DELETE', 'uri' => 'entity/processingplan/metadata/attributes/attr-1', 'payload' => []],
    );
});

it('supports processing plan material routes', function () {
    $this->client->willRespond('GET', 'entity/processingplan/plan-1/materials', [
        'rows' => [['id' => 'material-1', 'quantity' => 2]],
    ]);
    $this->client->willRespond('POST', 'entity/processingplan/plan-1/materials', [
        'id' => 'material-1',
        'quantity' => 2,
    ]);
    $this->client->willRespond('GET', 'entity/processingplan/plan-1/materials/material-1', [
        'id' => 'material-1',
        'quantity' => 2,
    ]);
    $this->client->willRespond('PUT', 'entity/processingplan/plan-1/materials/material-1', [
        'id' => 'material-1',
        'quantity' => 3,
    ]);
    $this->client->willRespond('POST', 'entity/processingplan/plan-1/materials/delete', [
        ['meta' => ['href' => 'https://example.test/material-1', 'type' => 'processingplanmaterial']],
    ]);

    $list = $this->api->getProcessingPlanMaterials('plan-1', limit: 100, expand: 'assortment');
    $created = $this->api->createProcessingPlanMaterials('plan-1', new ProcessingPlanMaterialDto(quantity: 2));
    $found = $this->api->getProcessingPlanMaterialById('plan-1', 'material-1');
    $updated = $this->api->updateProcessingPlanMaterial('plan-1', 'material-1', new ProcessingPlanMaterialDto(quantity: 3));
    $this->api->deleteProcessingPlanMaterial('plan-1', 'material-1');
    $deleted = $this->api->deleteProcessingPlanMaterialsBatch('plan-1', new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/material-1', type: 'processingplanmaterial')),
    ]));

    expect($list)->toBeInstanceOf(ProcessingPlanMaterialListDto::class);
    expect($created)->toBeInstanceOf(ProcessingPlanMaterialDto::class);
    expect($found->quantity)->toBe(2.0);
    expect($updated->quantity)->toBe(3.0);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('supports processing plan product routes', function () {
    $this->client->willRespond('GET', 'entity/processingplan/plan-1/products', [
        'rows' => [['id' => 'product-1', 'quantity' => 1]],
    ]);
    $this->client->willRespond('POST', 'entity/processingplan/plan-1/products', [
        'id' => 'product-1',
        'quantity' => 1,
    ]);
    $this->client->willRespond('GET', 'entity/processingplan/plan-1/products/product-1', [
        'id' => 'product-1',
        'quantity' => 1,
    ]);
    $this->client->willRespond('PUT', 'entity/processingplan/plan-1/products/product-1', [
        'id' => 'product-1',
        'quantity' => 4,
    ]);
    $this->client->willRespond('POST', 'entity/processingplan/plan-1/products/delete', [
        ['meta' => ['href' => 'https://example.test/product-1', 'type' => 'processingplanresult']],
    ]);

    $list = $this->api->getProcessingPlanProducts('plan-1', limit: 100, expand: 'assortment');
    $created = $this->api->createProcessingPlanProducts('plan-1', new ProcessingPlanProductDto(quantity: 1));
    $found = $this->api->getProcessingPlanProductById('plan-1', 'product-1');
    $updated = $this->api->updateProcessingPlanProduct('plan-1', 'product-1', new ProcessingPlanProductDto(quantity: 4));
    $this->api->deleteProcessingPlanProduct('plan-1', 'product-1');
    $deleted = $this->api->deleteProcessingPlanProductsBatch('plan-1', new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/product-1', type: 'processingplanresult')),
    ]));

    expect($list)->toBeInstanceOf(ProcessingPlanProductListDto::class);
    expect($created)->toBeInstanceOf(ProcessingPlanProductDto::class);
    expect($found->quantity)->toBe(1.0);
    expect($updated->quantity)->toBe(4.0);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('supports processing plan stage routes', function () {
    $this->client->willRespond('GET', 'entity/processingplan/plan-1/stages', [
        'rows' => [['id' => 'stage-1', 'standardHour' => 2]],
    ]);
    $this->client->willRespond('GET', 'entity/processingplan/plan-1/stages/stage-1', [
        'id' => 'stage-1',
        'standardHour' => 2,
    ]);
    $this->client->willRespond('PUT', 'entity/processingplan/plan-1/stages/stage-1', [
        'id' => 'stage-1',
        'standardHour' => 3,
    ]);

    $list = $this->api->getProcessingPlanStages('plan-1', limit: 100, expand: 'processingProcessPosition');
    $found = $this->api->getProcessingPlanStageById('plan-1', 'stage-1');
    $updated = $this->api->updateProcessingPlanStage('plan-1', 'stage-1', new ProcessingPlanStageDto(standardHour: 3));

    expect($list)->toBeInstanceOf(ProcessingPlanStageListDto::class);
    expect($found)->toBeInstanceOf(ProcessingPlanStageDto::class);
    expect($found->standardHour)->toBe(2.0);
    expect($updated->standardHour)->toBe(3.0);
});

it('exposes processing plans api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->processingPlansApi())->toBeInstanceOf(ProcessingPlansApi::class);
    expect($sdk->processingPlansApi())->toBeInstanceOf(ProcessingPlansApiInterface::class);
});
