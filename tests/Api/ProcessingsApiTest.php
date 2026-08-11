<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\Processings\ProcessingsApi;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingDto;
use PkmStudio\MoySkladClient\Api\Documents\Processings\Filters\ProcessingFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs\ProcessingListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ProcessingsApi($this->client);
});

it('gets processings using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/processing', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getProcessings(filter: ProcessingFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(ProcessingListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ProcessingDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/processing',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the Processing dto shape without losing unknown fields', function () {
    $document = ProcessingDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports processings crud routes', function () {
    $this->client->willRespond('POST', 'entity/processing', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/processing/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/processing/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createProcessing(new ProcessingDto(name: '00001'));
    $received = $this->api->getProcessingById('doc-1');
    $updated = $this->api->updateProcessing('doc-1', new ProcessingDto(applicable: false));
    $this->api->deleteProcessing('doc-1');

    expect($created)->toBeInstanceOf(ProcessingDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/processing/doc-1',
        'payload' => [],
    ]);
});

it('exposes processings api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->processingsApi())->toBeInstanceOf(ProcessingsApi::class);
});
