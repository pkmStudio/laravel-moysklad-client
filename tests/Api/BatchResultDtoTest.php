<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\BatchResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteRowResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateRowResultDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Tasks\TasksApi;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

it('hydrates mixed batch rows without losing partial errors', function () {
    $collection = MoySkladDtoCollection::fromBatchRows(ProductDto::class, [
        ['id' => 'p-1', 'name' => 'Товар'],
        ['errors' => [['error' => 'Некорректное поле', 'code' => 3000]], 'index' => 1],
    ]);

    expect($collection->all()[0])->toBeInstanceOf(ProductDto::class);
    expect($collection->all()[1])->toBeInstanceOf(BatchResultDto::class);
    expect($collection->all()[1]->failed())->toBeTrue();
    expect($collection->all()[1]->errors[0]['code'])->toBe(3000);
    expect($collection->all()[1]->toArray()['index'])->toBe(1);
});

it('keeps delete result dto backward compatible with delete row result dto', function () {
    $result = DeleteResultDto::fromArray([
        'meta' => ['href' => 'https://example.test/entity/product/p-1', 'type' => 'product'],
        'errors' => [['error' => 'Нельзя удалить', 'code' => 1010]],
    ]);

    expect($result)->toBeInstanceOf(DeleteResultDto::class);
    expect($result)->toBeInstanceOf(DeleteRowResultDto::class);
    expect($result->meta)->toBeInstanceOf(MetaDto::class);
    expect($result->failed())->toBeTrue();
});

it('hydrates state batch error rows into state row result dto', function () {
    $collection = MoySkladDtoCollection::fromBatchRows(StateDto::class, [
        ['id' => 'state-1', 'name' => 'Новый'],
        ['errors' => [['error' => 'Некорректный статус', 'code' => 3020]]],
    ]);

    expect($collection->all()[0])->toBeInstanceOf(StateDto::class);
    expect($collection->all()[1])->toBeInstanceOf(StateRowResultDto::class);
    expect($collection->all()[1]->failed())->toBeTrue();
});

it('uses state row result dto for SDK state batch methods', function () {
    $client = new FakeMoySkladClient;
    $api = new TasksApi($client);

    $client->willRespond('POST', 'entity/task/metadata/states/batch', [
        ['id' => 'state-1', 'name' => 'Новый'],
        ['errors' => [['error' => 'Некорректный статус', 'code' => 3020]]],
    ]);

    $result = $api->createTaskMetadataStatesBatch(new MoySkladDtoCollection([
        new StateDto(name: 'Новый'),
        new StateDto(name: ''),
    ]));

    expect($result->all()[0])->toBeInstanceOf(StateDto::class);
    expect($result->all()[1])->toBeInstanceOf(StateRowResultDto::class);
});
