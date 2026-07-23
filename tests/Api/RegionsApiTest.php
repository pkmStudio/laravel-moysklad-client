<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\Regions\RegionsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Regions\DTOs\RegionDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Regions\DTOs\RegionListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Regions\Filters\RegionFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new RegionsApi($this->client);
});

it('gets regions using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/region', [
        'rows' => [['id' => 'region-1', 'name' => 'Москва']],
    ]);

    $result = $this->api->getRegions(
        filter: RegionFilter::make()->name('Москва'),
    );

    expect($result)->toBeInstanceOf(RegionListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(RegionDto::class);
    expect($result->rows->all()[0]->name)->toBe('Москва');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/region',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=Москва'],
    ]);
});

it('hydrates the region dto shape without losing unknown fields', function () {
    $region = RegionDto::fromArray([
        'name' => 'Москва',
        'code' => '77',
        'externalCode' => 'msk',
        'version' => 3,
        'unknownField' => 'kept',
    ]);

    expect($region->version)->toBe(3);
    expect($region->externalCode)->toBe('msk');
    expect($region->toArray()['unknownField'])->toBe('kept');
});

it('gets a region by id', function () {
    $this->client->willRespond('GET', 'entity/region/region-1', ['id' => 'region-1', 'name' => 'Москва']);

    $region = $this->api->getRegionById('region-1');

    expect($region)->toBeInstanceOf(RegionDto::class);
    expect($region->id)->toBe('region-1');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/region/region-1',
        'payload' => [],
    ]);
});

it('exposes regions api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->regionsApi())->toBeInstanceOf(RegionsApi::class);
});
