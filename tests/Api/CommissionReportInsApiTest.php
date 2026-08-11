<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\CommissionReportInsApi;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs\CommissionReportInDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\Filters\CommissionReportInFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs\CommissionReportInListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new CommissionReportInsApi($this->client);
});

it('gets commissionreportins using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/commissionreportin', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getCommissionReportInList(filter: CommissionReportInFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(CommissionReportInListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(CommissionReportInDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/commissionreportin',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the CommissionReportIn dto shape without losing unknown fields', function () {
    $document = CommissionReportInDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports commissionreportins crud routes', function () {
    $this->client->willRespond('POST', 'entity/commissionreportin', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/commissionreportin/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/commissionreportin/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createCommissionReportIn(new CommissionReportInDto(name: '00001'));
    $received = $this->api->getCommissionReportInById('doc-1');
    $updated = $this->api->updateCommissionReportIn('doc-1', new CommissionReportInDto(applicable: false));
    $this->api->deleteCommissionReportIn('doc-1');

    expect($created)->toBeInstanceOf(CommissionReportInDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/commissionreportin/doc-1',
        'payload' => [],
    ]);
});

it('exposes commissionreportins api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->commissionReportInsApi())->toBeInstanceOf(CommissionReportInsApi::class);
});
