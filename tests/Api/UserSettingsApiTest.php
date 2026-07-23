<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\UserSettings\Contracts\UserSettingsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\UserSettings\DTOs\UserSettingsDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\UserSettings\UserSettingsApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new UserSettingsApi($this->client);
});

it('gets user settings', function () {
    $this->client->willRespond('GET', 'context/usersettings', [
        'locale' => 'ru_RU',
        'printFormat' => 'pdf',
        'autoShowReports' => false,
        'defaultPlace' => ['href' => 'https://example.test/store', 'type' => 'store'],
    ]);

    $settings = $this->api->getUserSettings();

    expect($settings)->toBeInstanceOf(UserSettingsDto::class);
    expect($settings->locale)->toBe('ru_RU');
    expect($settings->autoShowReports)->toBeFalse();
    expect($settings->defaultPlace?->type)->toBe('store');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'context/usersettings',
        'payload' => [],
    ]);
});

it('updates user settings', function () {
    $this->client->willRespond('PUT', 'context/usersettings', [
        'locale' => 'en_US',
        'fieldsPerRow' => 2,
    ]);

    $settings = $this->api->updateUserSettings(new UserSettingsDto(
        locale: 'en_US',
        fieldsPerRow: 2,
        defaultCompany: new MetaDto(
            href: 'https://example.test/organization',
            type: 'organization',
        ),
    ));

    expect($settings->locale)->toBe('en_US');
    expect($settings->fieldsPerRow)->toBe(2);
    expect($this->client->calls[0])->toBe([
        'method' => 'PUT',
        'uri' => 'context/usersettings',
        'payload' => [
            'defaultCompany' => ['href' => 'https://example.test/organization', 'type' => 'organization'],
            'fieldsPerRow' => 2,
            'locale' => 'en_US',
        ],
    ]);
});

it('hydrates the user settings dto shape without losing unknown fields', function () {
    $settings = UserSettingsDto::fromArray([
        'defaultScreen' => 'importcustom',
        'mailFooter' => 'подпись',
        'defaultProject' => ['href' => 'https://example.test/project', 'type' => 'project', 'name' => 'Проект'],
        'unknownField' => 'kept',
    ]);

    expect($settings->defaultScreen)->toBe('importcustom');
    expect($settings->defaultProject?->toArray()['name'])->toBe('Проект');
    expect($settings->toArray()['unknownField'])->toBe('kept');
});

it('exposes user settings api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->userSettingsApi())->toBeInstanceOf(UserSettingsApi::class);
    expect($sdk->userSettingsApi())->toBeInstanceOf(UserSettingsApiInterface::class);
});
