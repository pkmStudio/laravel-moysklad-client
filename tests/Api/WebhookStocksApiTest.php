<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\Contracts\WebhookStocksApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\DTOs\WebhookStockDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\DTOs\WebhookStockListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\Filters\WebhookStockFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\WebhookStocks\WebhookStocksApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new WebhookStocksApi($this->client);
});

it('gets webhook stocks using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/webhookstock', [
        'rows' => [[
            'id' => 'webhookstock-1',
            'stockType' => 'stock',
            'reportType' => 'all',
            'url' => 'https://example.test/stock-hook',
            'enabled' => true,
        ]],
    ]);

    $result = $this->api->getWebhookStocks(
        filter: WebhookStockFilter::make()->stockType('stock')->reportType('all')->enabled(true),
    );

    expect($result)->toBeInstanceOf(WebhookStockListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(WebhookStockDto::class);
    expect($result->rows->all()[0]->url)->toBe('https://example.test/stock-hook');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/webhookstock',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'stockType=stock;reportType=all;enabled=true'],
    ]);
});

it('hydrates the webhook stock dto shape without losing unknown fields', function () {
    $webhookStock = WebhookStockDto::fromArray([
        'meta' => ['href' => 'https://example.test/webhookstock-1', 'type' => 'webhookstock'],
        'id' => 'webhookstock-1',
        'accountId' => 'account-1',
        'stockType' => 'stock',
        'reportType' => 'bystore',
        'url' => 'https://example.test/stock-hook',
        'enabled' => true,
        'authorApplication' => ['meta' => ['href' => 'https://example.test/application-1', 'type' => 'application']],
        'unknownField' => 'kept',
    ]);

    expect($webhookStock->meta)->toBeInstanceOf(MetaDto::class);
    expect($webhookStock->reportType)->toBe('bystore');
    expect($webhookStock->authorApplication['meta']['type'])->toBe('application');
    expect($webhookStock->toArray()['unknownField'])->toBe('kept');
});

it('supports webhook stock crud routes', function () {
    $this->client->willRespond('POST', 'entity/webhookstock', ['id' => 'webhookstock-1', 'stockType' => 'stock']);
    $this->client->willRespond('GET', 'entity/webhookstock/webhookstock-1', ['id' => 'webhookstock-1', 'reportType' => 'all']);
    $this->client->willRespond('PUT', 'entity/webhookstock/webhookstock-1', ['id' => 'webhookstock-1', 'enabled' => false]);

    $created = $this->api->createWebhookStock(new WebhookStockDto(
        stockType: 'stock',
        reportType: 'all',
        url: 'https://example.test/stock-hook',
        enabled: true,
    ));
    $found = $this->api->getWebhookStockById('webhookstock-1');
    $updated = $this->api->updateWebhookStock('webhookstock-1', new WebhookStockDto(enabled: false));
    $this->api->deleteWebhookStock('webhookstock-1');

    expect($created)->toBeInstanceOf(WebhookStockDto::class);
    expect($found->reportType)->toBe('all');
    expect($updated->enabled)->toBeFalse();
    expect($this->client->calls)->toBe([
        ['method' => 'POST', 'uri' => 'entity/webhookstock', 'payload' => [
            'stockType' => 'stock',
            'reportType' => 'all',
            'url' => 'https://example.test/stock-hook',
            'enabled' => true,
        ]],
        ['method' => 'GET', 'uri' => 'entity/webhookstock/webhookstock-1', 'payload' => []],
        ['method' => 'PUT', 'uri' => 'entity/webhookstock/webhookstock-1', 'payload' => ['enabled' => false]],
        ['method' => 'DELETE', 'uri' => 'entity/webhookstock/webhookstock-1', 'payload' => []],
    ]);
});

it('supports webhook stock batch routes', function () {
    $this->client->willRespond('POST', 'entity/webhookstock/batch', [
        ['id' => 'webhookstock-1', 'stockType' => 'stock', 'reportType' => 'all'],
    ]);
    $this->client->willRespond('POST', 'entity/webhookstock/delete', [
        ['meta' => ['href' => 'https://example.test/webhookstock-1', 'type' => 'webhookstock']],
    ]);

    $created = $this->api->createOrUpdateWebhookStocksBatch(new MoySkladDtoCollection([
        new WebhookStockDto(
            stockType: 'stock',
            reportType: 'all',
            url: 'https://example.test/stock-hook',
            enabled: true,
        ),
    ]));
    $deleted = $this->api->deleteWebhookStocksBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/webhookstock-1', type: 'webhookstock')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(WebhookStockDto::class);
    expect($created->all()[0]->reportType)->toBe('all');
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('exposes webhook stocks api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->webhookStocksApi())->toBeInstanceOf(WebhookStocksApi::class);
    expect($sdk->webhookStocksApi())->toBeInstanceOf(WebhookStocksApiInterface::class);
});
