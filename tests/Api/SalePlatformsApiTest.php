<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\Contracts\SalePlatformsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\DTOs\SalePlatformDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\DTOs\SalePlatformListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\Filters\SalePlatformFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\SalePlatformsApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new SalePlatformsApi($this->client);
});

it('gets sale platforms using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/saleplatform', [
        'rows' => [['id' => 'sale-platform-1', 'name' => 'Avito', 'salePlatformGroup' => 'MARKETPLACES']],
    ]);

    $result = $this->api->getSalePlatforms(
        filter: SalePlatformFilter::make()->salePlatformGroup('MARKETPLACES'),
    );

    expect($result)->toBeInstanceOf(SalePlatformListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(SalePlatformDto::class);
    expect($result->rows->all()[0]->name)->toBe('Avito');
    expect($result->rows->all()[0]->salePlatformGroup)->toBe('MARKETPLACES');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/saleplatform',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'salePlatformGroup=MARKETPLACES'],
    ]);
});

it('hydrates the sale platform dto shape without losing unknown fields', function () {
    $salePlatform = SalePlatformDto::fromArray([
        'id' => 'sale-platform-1',
        'name' => 'Avito',
        'salePlatformGroup' => 'MARKETPLACES',
        'unknownField' => 'kept',
    ]);

    expect($salePlatform->id)->toBe('sale-platform-1');
    expect($salePlatform->salePlatformGroup)->toBe('MARKETPLACES');
    expect($salePlatform->toArray()['unknownField'])->toBe('kept');
});

it('gets a sale platform by id', function () {
    $this->client->willRespond('GET', 'entity/saleplatform/sale-platform-1', [
        'id' => 'sale-platform-1',
        'name' => 'Avito',
    ]);

    $salePlatform = $this->api->getSalePlatformById('sale-platform-1');

    expect($salePlatform)->toBeInstanceOf(SalePlatformDto::class);
    expect($salePlatform->id)->toBe('sale-platform-1');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/saleplatform/sale-platform-1',
        'payload' => [],
    ]);
});

it('exposes sale platforms api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->salePlatformsApi())->toBeInstanceOf(SalePlatformsApi::class);
    expect($sdk->salePlatformsApi())->toBeInstanceOf(SalePlatformsApiInterface::class);
});
