<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\CashOuts\CashOutsApi;
use PkmStudio\MoySkladClient\Api\Documents\CashOuts\DTOs\CashOutDto;
use PkmStudio\MoySkladClient\Api\Documents\CashOuts\Filters\CashOutFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\CashOuts\DTOs\CashOutListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new CashOutsApi($this->client);
});

it('gets cashouts using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/cashout', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getCashOutList(filter: CashOutFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(CashOutListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(CashOutDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/cashout',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the CashOut dto shape without losing unknown fields', function () {
    $document = CashOutDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports cashouts crud routes', function () {
    $this->client->willRespond('POST', 'entity/cashout', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/cashout/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/cashout/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createCashOut(new CashOutDto(name: '00001'));
    $received = $this->api->getCashOutById('doc-1');
    $updated = $this->api->updateCashOut('doc-1', new CashOutDto(applicable: false));
    $this->api->deleteCashOut('doc-1');

    expect($created)->toBeInstanceOf(CashOutDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/cashout/doc-1',
        'payload' => [],
    ]);
});

it('exposes cashouts api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->cashOutsApi())->toBeInstanceOf(CashOutsApi::class);
});
