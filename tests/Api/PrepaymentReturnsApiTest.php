<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\PrepaymentReturnsApi;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs\PrepaymentReturnDto;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\Filters\PrepaymentReturnFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\PrepaymentReturns\DTOs\PrepaymentReturnListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new PrepaymentReturnsApi($this->client);
});

it('gets prepaymentreturns using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/prepaymentreturn', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getPrepaymentReturnList(filter: PrepaymentReturnFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(PrepaymentReturnListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(PrepaymentReturnDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/prepaymentreturn',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the PrepaymentReturn dto shape without losing unknown fields', function () {
    $document = PrepaymentReturnDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('exposes prepaymentreturns api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->prepaymentReturnsApi())->toBeInstanceOf(PrepaymentReturnsApi::class);
});
