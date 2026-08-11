<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\InvoiceOutsApi;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\DTOs\InvoiceOutDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\Filters\InvoiceOutFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceOuts\DTOs\InvoiceOutListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new InvoiceOutsApi($this->client);
});

it('gets invoiceouts using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/invoiceout', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getInvoiceOutList(filter: InvoiceOutFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(InvoiceOutListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(InvoiceOutDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/invoiceout',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the InvoiceOut dto shape without losing unknown fields', function () {
    $document = InvoiceOutDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports invoiceouts crud routes', function () {
    $this->client->willRespond('POST', 'entity/invoiceout', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/invoiceout/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/invoiceout/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createInvoiceOut(new InvoiceOutDto(name: '00001'));
    $received = $this->api->getInvoiceOutById('doc-1');
    $updated = $this->api->updateInvoiceOut('doc-1', new InvoiceOutDto(applicable: false));
    $this->api->deleteInvoiceOut('doc-1');

    expect($created)->toBeInstanceOf(InvoiceOutDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/invoiceout/doc-1',
        'payload' => [],
    ]);
});

it('exposes invoiceouts api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->invoiceOutsApi())->toBeInstanceOf(InvoiceOutsApi::class);
});
