<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\Contracts\SalesChannelsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\DTOs\SalesChannelDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\DTOs\SalesChannelListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\Filters\SalesChannelFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\SalesChannelsApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new SalesChannelsApi($this->client);
});

it('gets sales channels using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/saleschannel', [
        'rows' => [[
            'id' => 'saleschannel-1',
            'name' => 'Интернет-магазин',
            'type' => 'ECOMMERCE',
            'archived' => false,
        ]],
    ]);

    $result = $this->api->getSalesChannels(
        filter: SalesChannelFilter::make()->type('ECOMMERCE')->archived(false)->nameContains('Интернет'),
    );

    expect($result)->toBeInstanceOf(SalesChannelListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(SalesChannelDto::class);
    expect($result->rows->all()[0]->type)->toBe('ECOMMERCE');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/saleschannel',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'type=ECOMMERCE;archived=false;name~Интернет'],
    ]);
});

it('hydrates the sales channel dto shape without losing unknown fields', function () {
    $salesChannel = SalesChannelDto::fromArray([
        'meta' => ['href' => 'https://example.test/saleschannel-1', 'type' => 'saleschannel'],
        'id' => 'saleschannel-1',
        'accountId' => 'account-1',
        'archived' => false,
        'code' => 'shop',
        'description' => 'Заказы из интернет-магазина',
        'externalCode' => 'external-shop',
        'group' => ['meta' => ['href' => 'https://example.test/group-1', 'type' => 'group']],
        'name' => 'Интернет-магазин',
        'owner' => ['meta' => ['href' => 'https://example.test/employee-1', 'type' => 'employee']],
        'shared' => true,
        'type' => 'ECOMMERCE',
        'updated' => '2026-07-23 12:00:00.000',
        'unknownField' => 'kept',
    ]);

    expect($salesChannel->meta)->toBeInstanceOf(MetaDto::class);
    expect($salesChannel->description)->toBe('Заказы из интернет-магазина');
    expect($salesChannel->owner['meta']['type'])->toBe('employee');
    expect($salesChannel->toArray()['unknownField'])->toBe('kept');
});

it('supports sales channel crud routes', function () {
    $this->client->willRespond('POST', 'entity/saleschannel', ['id' => 'saleschannel-1', 'name' => 'ИМ']);
    $this->client->willRespond('GET', 'entity/saleschannel/saleschannel-1', ['id' => 'saleschannel-1', 'type' => 'ECOMMERCE']);
    $this->client->willRespond('PUT', 'entity/saleschannel/saleschannel-1', ['id' => 'saleschannel-1', 'archived' => true]);

    $created = $this->api->createSalesChannel(new SalesChannelDto(
        name: 'ИМ',
        type: 'ECOMMERCE',
        shared: true,
    ));
    $found = $this->api->getSalesChannelById('saleschannel-1');
    $updated = $this->api->updateSalesChannel('saleschannel-1', new SalesChannelDto(archived: true));
    $this->api->deleteSalesChannel('saleschannel-1');

    expect($created)->toBeInstanceOf(SalesChannelDto::class);
    expect($found->type)->toBe('ECOMMERCE');
    expect($updated->archived)->toBeTrue();
    expect($this->client->calls)->toBe([
        ['method' => 'POST', 'uri' => 'entity/saleschannel', 'payload' => [
            'name' => 'ИМ',
            'shared' => true,
            'type' => 'ECOMMERCE',
        ]],
        ['method' => 'GET', 'uri' => 'entity/saleschannel/saleschannel-1', 'payload' => []],
        ['method' => 'PUT', 'uri' => 'entity/saleschannel/saleschannel-1', 'payload' => ['archived' => true]],
        ['method' => 'DELETE', 'uri' => 'entity/saleschannel/saleschannel-1', 'payload' => []],
    ]);
});

it('supports sales channel batch routes', function () {
    $this->client->willRespond('POST', 'entity/saleschannel/batch', [
        ['id' => 'saleschannel-1', 'name' => 'ИМ', 'type' => 'ECOMMERCE'],
    ]);
    $this->client->willRespond('POST', 'entity/saleschannel/delete', [
        ['meta' => ['href' => 'https://example.test/saleschannel-1', 'type' => 'saleschannel']],
    ]);

    $created = $this->api->createSalesChannelsBatch(new MoySkladDtoCollection([
        new SalesChannelDto(name: 'ИМ', type: 'ECOMMERCE'),
    ]));
    $deleted = $this->api->deleteSalesChannelsBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/saleschannel-1', type: 'saleschannel')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(SalesChannelDto::class);
    expect($created->all()[0]->type)->toBe('ECOMMERCE');
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('exposes sales channels api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->salesChannelsApi())->toBeInstanceOf(SalesChannelsApi::class);
    expect($sdk->salesChannelsApi())->toBeInstanceOf(SalesChannelsApiInterface::class);
});
