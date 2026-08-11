<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\CommissionReportOutsApi;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\DTOs\CommissionReportOutDto;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\Filters\CommissionReportOutFilter;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;
use PkmStudio\MoySkladClient\Api\Documents\CommissionReportOuts\DTOs\CommissionReportOutListDto;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new CommissionReportOutsApi($this->client);
});

it('gets commissionreportouts using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/commissionreportout', [
        'meta' => ['size' => 1, 'limit' => 1000, 'offset' => 0],
        'rows' => [['id' => 'doc-1', 'name' => '00001']],
    ]);

    $result = $this->api->getCommissionReportOutList(filter: CommissionReportOutFilter::make()->name('00001')->applicable(true));

    expect($result)->toBeInstanceOf(CommissionReportOutListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(CommissionReportOutDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/commissionreportout',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=00001;applicable=true'],
    ]);
});

it('hydrates the CommissionReportOut dto shape without losing unknown fields', function () {
    $document = CommissionReportOutDto::fromArray([
        'id' => 'doc-1',
        'name' => '00001',
        'moment' => '2026-08-11 12:00:00',
        'applicable' => true,
        'unknownField' => 'kept',
    ]);

    expect($document->id)->toBe('doc-1');
    expect($document->toArray()['unknownField'])->toBe('kept');
});

it('supports commissionreportouts crud routes', function () {
    $this->client->willRespond('POST', 'entity/commissionreportout', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('GET', 'entity/commissionreportout/doc-1', ['id' => 'doc-1', 'name' => '00001']);
    $this->client->willRespond('PUT', 'entity/commissionreportout/doc-1', ['id' => 'doc-1', 'applicable' => false]);

    $created = $this->api->createCommissionReportOut(new CommissionReportOutDto(name: '00001'));
    $received = $this->api->getCommissionReportOutById('doc-1');
    $updated = $this->api->updateCommissionReportOut('doc-1', new CommissionReportOutDto(applicable: false));
    $this->api->deleteCommissionReportOut('doc-1');

    expect($created)->toBeInstanceOf(CommissionReportOutDto::class);
    expect($received->id)->toBe('doc-1');
    expect($updated->applicable)->toBeFalse();
    expect($this->client->calls[3])->toBe([
        'method' => 'DELETE',
        'uri' => 'entity/commissionreportout/doc-1',
        'payload' => [],
    ]);
});

it('exposes commissionreportouts api from the sdk root', function () {
    $sdk = new PkmStudio\MoySkladClient\MoySkladClientSdk($this->client);

    expect($sdk->commissionReportOutsApi())->toBeInstanceOf(CommissionReportOutsApi::class);
});
