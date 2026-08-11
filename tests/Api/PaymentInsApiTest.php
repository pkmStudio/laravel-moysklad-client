<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\PaymentIns\PaymentInsApi;
use PkmStudio\MoySkladClient\Api\Documents\PaymentIns\DTOs\PaymentInDto;
use PkmStudio\MoySkladClient\Api\Documents\PaymentIns\Filters\PaymentInFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\PaymentIns\DTOs\PaymentInListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new PaymentInsApi($this->client);
});

it('gets paymentins using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/paymentin', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getPaymentInList(filter: PaymentInFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(PaymentInListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(PaymentInDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/paymentin',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the PaymentIn dto shape without losing unknown fields', function () {
    $document = PaymentInDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports paymentins crud routes', function () {
    $this->client->willRespond('POST', 'entity/paymentin', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/paymentin/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/paymentin/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createPaymentIn(new PaymentInDto(name: '00001'));
    $received = $this->api->getPaymentInById('doc-1');
    $updated = $this->api->updatePaymentIn('doc-1', new PaymentInDto(applicable: false));
    $this->api->deletePaymentIn('doc-1');

    expect($created)->toBeInstanceOf(PaymentInDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/paymentin/doc-1',
        'payload' => [],
    ]);
});

it('exposes paymentins api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->paymentInsApi())->toBeInstanceOf(PaymentInsApi::class);
});
