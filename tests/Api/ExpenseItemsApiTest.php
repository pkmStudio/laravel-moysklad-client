<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\Contracts\ExpenseItemsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\DTOs\ExpenseItemDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\DTOs\ExpenseItemListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\ExpenseItemsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\Filters\ExpenseItemFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ExpenseItemsApi($this->client);
});

it('gets expense items using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/expenseitem', [
        'rows' => [[
            'id' => 'expenseitem-1',
            'name' => 'Налоги',
            'code' => 'tax',
        ]],
    ]);

    $result = $this->api->getExpenseItems(
        filter: ExpenseItemFilter::make()->nameContains('Налог')->code('tax'),
    );

    expect($result)->toBeInstanceOf(ExpenseItemListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ExpenseItemDto::class);
    expect($result->rows->all()[0]->name)->toBe('Налоги');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/expenseitem',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name~Налог;code=tax'],
    ]);
});

it('hydrates the expense item dto shape without losing unknown fields', function () {
    $expenseItem = ExpenseItemDto::fromArray([
        'meta' => ['href' => 'https://example.test/expenseitem-1', 'type' => 'expenseitem'],
        'id' => 'expenseitem-1',
        'accountId' => 'account-1',
        'code' => 'tax',
        'description' => 'Статья расходов налоги',
        'externalCode' => 'external-tax',
        'name' => 'Налоги',
        'updated' => '2026-07-23 12:00:00.000',
        'archived' => false,
        'shared' => true,
    ]);

    expect($expenseItem->meta)->toBeInstanceOf(MetaDto::class);
    expect($expenseItem->description)->toBe('Статья расходов налоги');
    expect($expenseItem->externalCode)->toBe('external-tax');
    expect($expenseItem->toArray()['archived'])->toBeFalse();
    expect($expenseItem->toArray()['shared'])->toBeTrue();
});

it('supports expense item crud routes', function () {
    $this->client->willRespond('POST', 'entity/expenseitem', ['id' => 'expenseitem-1', 'name' => 'Налоги']);
    $this->client->willRespond('GET', 'entity/expenseitem/expenseitem-1', ['id' => 'expenseitem-1', 'code' => 'tax']);
    $this->client->willRespond('PUT', 'entity/expenseitem/expenseitem-1', ['id' => 'expenseitem-1', 'description' => 'Обновлено']);

    $created = $this->api->createExpenseItem(new ExpenseItemDto(
        name: 'Налоги',
        description: 'Статья расходов налоги',
        code: 'tax',
    ));
    $found = $this->api->getExpenseItemById('expenseitem-1');
    $updated = $this->api->updateExpenseItem('expenseitem-1', new ExpenseItemDto(description: 'Обновлено'));
    $this->api->deleteExpenseItem('expenseitem-1');

    expect($created)->toBeInstanceOf(ExpenseItemDto::class);
    expect($found->code)->toBe('tax');
    expect($updated->description)->toBe('Обновлено');
    expect($this->client->calls)->toBe([
        ['method' => 'POST', 'uri' => 'entity/expenseitem', 'payload' => [
            'code' => 'tax',
            'description' => 'Статья расходов налоги',
            'name' => 'Налоги',
        ]],
        ['method' => 'GET', 'uri' => 'entity/expenseitem/expenseitem-1', 'payload' => []],
        ['method' => 'PUT', 'uri' => 'entity/expenseitem/expenseitem-1', 'payload' => ['description' => 'Обновлено']],
        ['method' => 'DELETE', 'uri' => 'entity/expenseitem/expenseitem-1', 'payload' => []],
    ]);
});

it('supports expense item batch routes', function () {
    $this->client->willRespond('POST', 'entity/expenseitem/batch', [
        ['id' => 'expenseitem-1', 'name' => 'Налоги'],
    ]);
    $this->client->willRespond('POST', 'entity/expenseitem/delete', [
        ['meta' => ['href' => 'https://example.test/expenseitem-1', 'type' => 'expenseitem']],
    ]);

    $created = $this->api->createExpenseItemsBatch(new MoySkladDtoCollection([
        new ExpenseItemDto(name: 'Налоги', code: 'tax'),
    ]));
    $deleted = $this->api->deleteExpenseItemsBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/expenseitem-1', type: 'expenseitem')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(ExpenseItemDto::class);
    expect($created->all()[0]->name)->toBe('Налоги');
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('exposes expense items api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->expenseItemsApi())->toBeInstanceOf(ExpenseItemsApi::class);
    expect($sdk->expenseItemsApi())->toBeInstanceOf(ExpenseItemsApiInterface::class);
});
