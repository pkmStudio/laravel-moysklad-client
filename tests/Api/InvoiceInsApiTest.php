<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\InvoiceInsApi;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\DTOs\InvoiceInDto;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\Filters\InvoiceInFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\InvoiceIns\DTOs\InvoiceInListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new InvoiceInsApi($this->client);
});

it('gets invoiceins using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/invoicein', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getInvoiceInList(filter: InvoiceInFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(InvoiceInListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(InvoiceInDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/invoicein',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the InvoiceIn dto shape without losing unknown fields', function () {
    $document = InvoiceInDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports invoiceins crud routes', function () {
    $this->client->willRespond('POST', 'entity/invoicein', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/invoicein/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/invoicein/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createInvoiceIn(new InvoiceInDto(name: '00001'));
    $received = $this->api->getInvoiceInById('doc-1');
    $updated = $this->api->updateInvoiceIn('doc-1', new InvoiceInDto(applicable: false));
    $this->api->deleteInvoiceIn('doc-1');

    expect($created)->toBeInstanceOf(InvoiceInDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/invoicein/doc-1',
        'payload' => [],
    ]);
});

it('exposes invoiceins api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->invoiceInsApi())->toBeInstanceOf(InvoiceInsApi::class);
});
