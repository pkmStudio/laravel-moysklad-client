<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\ProductionTasks\ProductionTasksApi;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ProductionTasksApi($this->client);
});

it('supports production task metadata attribute routes', function () {
    $this->client->willRespond('GET', 'entity/productiontask/metadata/attributes', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'attr-1', 'name' => 'Смена']],
    ]);
    $this->client->willRespond('POST', 'entity/productiontask/metadata/attributes', [
        'id' => 'attr-1',
        'name' => 'Смена',
    ]);

    $attributes = $this->api->getProductionTaskMetadataAttribute();
    $attribute = $this->api->createProductionTaskMetadataAttribute(new AttributeMetaInfoDto(name: 'Смена'));

    expect($attributes)->toBeInstanceOf(AttributeMetaInfoListDto::class);
    expect($attribute)->toBeInstanceOf(AttributeMetaInfoDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/productiontask/metadata/attributes',
        'payload' => ['limit' => 1000, 'offset' => 0],
    ]);
});

it('exposes productiontasks api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->productionTasksApi())->toBeInstanceOf(ProductionTasksApi::class);
});
