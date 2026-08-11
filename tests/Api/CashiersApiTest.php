<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\CashiersApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\Contracts\CashiersApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\DTOs\CashierDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\DTOs\CashierListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\Filters\CashierFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new CashiersApi($this->client);
});

it('gets cashiers using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/retailstore/retail-store-1/cashiers', [
        'rows' => [[
            'id' => 'cashier-1',
            'accountId' => 'account-1',
            'employee' => ['meta' => ['href' => 'https://example.test/employee-1', 'type' => 'employee']],
            'retailStore' => ['meta' => ['href' => 'https://example.test/store-1', 'type' => 'retailstore']],
        ]],
    ]);

    $result = $this->api->getCashiers(
        'retail-store-1',
        limit: 100,
        filter: CashierFilter::make()->employee('https://example.test/employee-1'),
        expand: 'employee',
        order: 'id,asc',
    );

    expect($result)->toBeInstanceOf(CashierListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(CashierDto::class);
    expect($result->rows->all()[0]->accountId)->toBe('account-1');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/retailstore/retail-store-1/cashiers',
        'payload' => [
            'limit' => 100,
            'offset' => 0,
            'filter' => 'employee=https://example.test/employee-1',
            'expand' => 'employee',
            'order' => 'id,asc',
        ],
    ]);
});

it('hydrates the cashier dto shape without losing unknown fields', function () {
    $cashier = CashierDto::fromArray([
        'meta' => ['href' => 'https://example.test/cashier-1', 'type' => 'cashier'],
        'id' => 'cashier-1',
        'accountId' => 'account-1',
        'employee' => ['meta' => ['href' => 'https://example.test/employee-1', 'type' => 'employee']],
        'retailStore' => ['meta' => ['href' => 'https://example.test/store-1', 'type' => 'retailstore']],
        'unknownField' => 'kept',
    ]);

    expect($cashier->meta)->toBeInstanceOf(MetaDto::class);
    expect($cashier->employee['meta']['href'])->toBe('https://example.test/employee-1');
    expect($cashier->retailStore['meta']['type'])->toBe('retailstore');
    expect($cashier->toArray()['unknownField'])->toBe('kept');
});

it('gets a cashier by id', function () {
    $this->client->willRespond('GET', 'entity/retailstore/retail-store-1/cashiers/cashier-1', [
        'id' => 'cashier-1',
        'accountId' => 'account-1',
    ]);

    $cashier = $this->api->getCashierById('retail-store-1', 'cashier-1', expand: 'retailStore');

    expect($cashier)->toBeInstanceOf(CashierDto::class);
    expect($cashier->accountId)->toBe('account-1');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/retailstore/retail-store-1/cashiers/cashier-1',
        'payload' => ['expand' => 'retailStore'],
    ]);
});

it('exposes cashiers api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->cashiersApi())->toBeInstanceOf(CashiersApi::class);
    expect($sdk->cashiersApi())->toBeInstanceOf(CashiersApiInterface::class);
});
