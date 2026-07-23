<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\CompanySettingsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\Contracts\CompanySettingsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\DTOs\CompanySettingsDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\DTOs\CompanySettingsMetadataDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\DTOs\CustomEntityMetadataDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\DTOs\SubscriptionDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\DTOs\CurrencyDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\PriceTypes\DTOs\PriceTypeDto;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new CompanySettingsApi($this->client);
});

it('gets and updates company settings', function () {
    $this->client->willRespond('GET', 'context/companysettings', [
        'currency' => ['id' => 'currency-1', 'name' => 'руб'],
        'priceTypes' => [['id' => 'price-type-1', 'name' => 'Цена продажи']],
        'discountStrategy' => 'bySum',
        'globalOperationNumbering' => true,
        'checkShippingStock' => true,
        'checkMinPrice' => false,
        'useRecycleBin' => true,
        'useCompanyAddress' => true,
        'companyAddress' => 'company@example.test',
        'accountCountry' => 'RU',
    ]);
    $this->client->willRespond('PUT', 'context/companysettings', [
        'discountStrategy' => 'byPriority',
        'useRecycleBin' => false,
    ]);

    $settings = $this->api->getCompanySettings();
    $updated = $this->api->updateCompanySettings(new CompanySettingsDto(
        priceTypes: new MoySkladDtoCollection([
            new PriceTypeDto(name: 'Цена продажи'),
        ]),
        discountStrategy: 'byPriority',
        useRecycleBin: false,
    ));

    expect($settings)->toBeInstanceOf(CompanySettingsDto::class);
    expect($settings->currency)->toBeInstanceOf(CurrencyDto::class);
    expect($settings->priceTypes->all()[0])->toBeInstanceOf(PriceTypeDto::class);
    expect($settings->accountCountry)->toBe('RU');
    expect($updated->discountStrategy)->toBe('byPriority');
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'context/companysettings', 'payload' => []],
        [
            'method' => 'PUT',
            'uri' => 'context/companysettings',
            'payload' => [
                'priceTypes' => [['name' => 'Цена продажи']],
                'discountStrategy' => 'byPriority',
                'useRecycleBin' => false,
            ],
        ],
    ]);
});

it('hydrates company settings without losing unknown fields', function () {
    $settings = CompanySettingsDto::fromArray([
        'currency' => ['name' => 'руб'],
        'priceTypes' => [['name' => 'Цена продажи']],
        'discountStrategy' => 'bySum',
        'unknownField' => 'kept',
    ]);

    expect($settings->currency)->toBeInstanceOf(CurrencyDto::class);
    expect($settings->priceTypes->all()[0])->toBeInstanceOf(PriceTypeDto::class);
    expect($settings->toArray()['unknownField'])->toBe('kept');
});

it('gets company settings metadata', function () {
    $this->client->willRespond('GET', 'context/companysettings/metadata', [
        'meta' => ['href' => 'https://example.test/context/companysettings', 'type' => 'companysettings'],
        'customEntities' => [
            [
                'meta' => ['href' => 'https://example.test/customEntities/1', 'type' => 'customentitymetadata'],
                'entityMeta' => ['href' => 'https://example.test/entity/customentity/1', 'type' => 'customentity'],
                'attributes' => ['meta' => ['href' => 'https://example.test/attributes', 'type' => 'attributemetadata']],
                'id' => 'customentity-1',
                'name' => 'Партнеры',
                'createShared' => true,
            ],
        ],
    ]);

    $metadata = $this->api->getCompanySettingsMetadata();
    $customEntity = $metadata->customEntities->all()[0];

    expect($metadata)->toBeInstanceOf(CompanySettingsMetadataDto::class);
    expect($customEntity)->toBeInstanceOf(CustomEntityMetadataDto::class);
    expect($customEntity->meta)->toBeInstanceOf(MetaDto::class);
    expect($customEntity->entityMeta)->toBeInstanceOf(MetaDto::class);
    expect($customEntity->attributes)->toBeInstanceOf(AttributeMetaInfoListDto::class);
    expect($customEntity->createShared)->toBeTrue();
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'context/companysettings/metadata',
        'payload' => [],
    ]);
});

it('gets subscription', function () {
    $this->client->willRespond('GET', 'accountSettings/subscription', [
        'role' => 'ADMIN',
        'tariff' => 'PROFESSIONAL',
        'isSubscriptionChangeAvailable' => true,
        'subscriptionEndDate' => 1720000000000,
    ]);

    $subscription = $this->api->getSubscription();

    expect($subscription)->toBeInstanceOf(SubscriptionDto::class);
    expect($subscription->role)->toBe('ADMIN');
    expect($subscription->tariff)->toBe('PROFESSIONAL');
    expect($subscription->subscriptionEndDate)->toBe(1720000000000);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'accountSettings/subscription',
        'payload' => [],
    ]);
});

it('exposes company settings api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->companySettingsApi())->toBeInstanceOf(CompanySettingsApi::class);
    expect($sdk->companySettingsApi())->toBeInstanceOf(CompanySettingsApiInterface::class);
});
