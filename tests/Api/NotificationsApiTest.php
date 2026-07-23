<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\Contracts\NotificationsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\DTOs\NotificationChannelSettingsDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\DTOs\NotificationGroupSettingsDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\DTOs\NotificationSettingsDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\NotificationsApi;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new NotificationsApi($this->client);
});

it('gets notification settings', function () {
    $this->client->willRespond('GET', 'notification/settings', [
        'customerOrder' => [
            'enabled' => true,
            'channelsEnabled' => ['email' => true, 'interface' => true, 'push' => false],
        ],
    ]);

    $settings = $this->api->getNotificationSettings();

    expect($settings)->toBeInstanceOf(NotificationSettingsDto::class);
    expect($settings->customerOrder?->channelsEnabled?->interfaceEnabled)->toBeTrue();
    expect($settings->customerOrder?->channelsEnabled?->push)->toBeFalse();
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'notification/settings',
        'payload' => [],
    ]);
});

it('updates notification settings', function () {
    $this->client->willRespond('PUT', 'notification/settings', [
        'task' => [
            'enabled' => false,
            'channelsEnabled' => ['email' => false, 'interface' => true, 'push' => true],
        ],
    ]);

    $settings = $this->api->updateNotificationSettings(new NotificationSettingsDto(
        task: new NotificationGroupSettingsDto(
            enabled: false,
            channelsEnabled: new NotificationChannelSettingsDto(email: false, push: true, interfaceEnabled: true),
        ),
    ));

    expect($settings->task?->enabled)->toBeFalse();
    expect($settings->task?->channelsEnabled?->email)->toBeFalse();
    expect($this->client->calls[0])->toBe([
        'method' => 'PUT',
        'uri' => 'notification/settings',
        'payload' => [
            'task' => [
                'enabled' => false,
                'channelsEnabled' => ['email' => false, 'push' => true, 'interface' => true],
            ],
        ],
    ]);
});

it('hydrates the notification settings dto shape without losing unknown fields', function () {
    $settings = NotificationSettingsDto::fromArray([
        'onlineStores' => [
            'enabled' => true,
            'channelsEnabled' => ['email' => true, 'push' => false, 'interface' => true],
        ],
        'unknownField' => 'kept',
    ]);

    expect($settings->onlineStores?->enabled)->toBeTrue();
    expect($settings->onlineStores?->channelsEnabled?->interfaceEnabled)->toBeTrue();
    expect($settings->toArray()['unknownField'])->toBe('kept');
});

it('exposes notifications api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->notificationsApi())->toBeInstanceOf(NotificationsApi::class);
    expect($sdk->notificationsApi())->toBeInstanceOf(NotificationsApiInterface::class);
});
