<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\PaymentOutsApi;
use PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\DTOs\PaymentOutDto;
use PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\Filters\PaymentOutFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\DTOs\PaymentOutListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new PaymentOutsApi($this->client);
});

it('gets paymentouts using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/paymentout', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getPaymentOutList(filter: PaymentOutFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(PaymentOutListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(PaymentOutDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/paymentout',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the PaymentOut dto shape without losing unknown fields', function () {
    $document = PaymentOutDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports paymentouts crud routes', function () {
    $this->client->willRespond('POST', 'entity/paymentout', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/paymentout/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/paymentout/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createPaymentOut(new PaymentOutDto(name: '00001'));
    $received = $this->api->getPaymentOutById('doc-1');
    $updated = $this->api->updatePaymentOut('doc-1', new PaymentOutDto(applicable: false));
    $this->api->deletePaymentOut('doc-1');

    expect($created)->toBeInstanceOf(PaymentOutDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/paymentout/doc-1',
        'payload' => [],
    ]);
});

it('exposes paymentouts api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->paymentOutsApi())->toBeInstanceOf(PaymentOutsApi::class);
});
