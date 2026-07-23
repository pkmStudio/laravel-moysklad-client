<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\Contracts\WebhooksApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\DTOs\WebhookDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\DTOs\WebhookListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\Filters\WebhookFilter;
use PkmStudio\MoySkladClient\Api\Dictionaries\Webhooks\WebhooksApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new WebhooksApi($this->client);
});

it('gets webhooks using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/webhook', [
        'rows' => [[
            'id' => 'webhook-1',
            'entityType' => 'product',
            'url' => 'https://example.test/hook',
            'enabled' => true,
            'action' => 'UPDATE',
        ]],
    ]);

    $result = $this->api->getWebhooks(
        filter: WebhookFilter::make()->entityType('product')->enabled(true)->action('UPDATE'),
    );

    expect($result)->toBeInstanceOf(WebhookListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(WebhookDto::class);
    expect($result->rows->all()[0]->url)->toBe('https://example.test/hook');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/webhook',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'entityType=product;enabled=true;action=UPDATE'],
    ]);
});

it('hydrates the webhook dto shape without losing unknown fields', function () {
    $webhook = WebhookDto::fromArray([
        'meta' => ['href' => 'https://example.test/webhook-1', 'type' => 'webhook'],
        'id' => 'webhook-1',
        'accountId' => 'account-1',
        'entityType' => 'product',
        'url' => 'https://example.test/hook',
        'method' => 'POST',
        'enabled' => true,
        'action' => 'UPDATE',
        'diffType' => 'FIELDS',
        'authorApplication' => ['meta' => ['href' => 'https://example.test/application-1', 'type' => 'application']],
        'unknownField' => 'kept',
    ]);

    expect($webhook->meta)->toBeInstanceOf(MetaDto::class);
    expect($webhook->diffType)->toBe('FIELDS');
    expect($webhook->authorApplication['meta']['type'])->toBe('application');
    expect($webhook->toArray()['unknownField'])->toBe('kept');
});

it('supports webhook crud routes', function () {
    $this->client->willRespond('POST', 'entity/webhook', ['id' => 'webhook-1', 'action' => 'CREATE']);
    $this->client->willRespond('GET', 'entity/webhook/webhook-1', ['id' => 'webhook-1', 'entityType' => 'service']);
    $this->client->willRespond('PUT', 'entity/webhook/webhook-1', ['id' => 'webhook-1', 'enabled' => false]);

    $created = $this->api->createWebhook(new WebhookDto(
        entityType: 'service',
        url: 'https://example.test/hook',
        enabled: true,
        action: 'CREATE',
    ));
    $found = $this->api->getWebhookById('webhook-1');
    $updated = $this->api->updateWebhook('webhook-1', new WebhookDto(enabled: false));
    $this->api->deleteWebhook('webhook-1');

    expect($created)->toBeInstanceOf(WebhookDto::class);
    expect($found->entityType)->toBe('service');
    expect($updated->enabled)->toBeFalse();
    expect($this->client->calls)->toBe([
        ['method' => 'POST', 'uri' => 'entity/webhook', 'payload' => [
            'entityType' => 'service',
            'url' => 'https://example.test/hook',
            'enabled' => true,
            'action' => 'CREATE',
        ]],
        ['method' => 'GET', 'uri' => 'entity/webhook/webhook-1', 'payload' => []],
        ['method' => 'PUT', 'uri' => 'entity/webhook/webhook-1', 'payload' => ['enabled' => false]],
        ['method' => 'DELETE', 'uri' => 'entity/webhook/webhook-1', 'payload' => []],
    ]);
});

it('supports webhook batch routes', function () {
    $this->client->willRespond('POST', 'entity/webhook/batch', [
        ['id' => 'webhook-1', 'action' => 'UPDATE', 'diffType' => 'FIELDS'],
    ]);
    $this->client->willRespond('POST', 'entity/webhook/delete', [
        ['meta' => ['href' => 'https://example.test/webhook-1', 'type' => 'webhook']],
    ]);

    $created = $this->api->createOrUpdateWebhooksBatch(new MoySkladDtoCollection([
        new WebhookDto(
            entityType: 'product',
            url: 'https://example.test/hook',
            enabled: true,
            action: 'UPDATE',
            diffType: 'FIELDS',
        ),
    ]));
    $deleted = $this->api->deleteWebhooksBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/webhook-1', type: 'webhook')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(WebhookDto::class);
    expect($created->all()[0]->diffType)->toBe('FIELDS');
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('exposes webhooks api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->webhooksApi())->toBeInstanceOf(WebhooksApi::class);
    expect($sdk->webhooksApi())->toBeInstanceOf(WebhooksApiInterface::class);
});
