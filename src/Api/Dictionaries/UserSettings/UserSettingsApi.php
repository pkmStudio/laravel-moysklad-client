<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\UserSettings;

use PkmStudio\MoySkladClient\Api\Dictionaries\UserSettings\Contracts\UserSettingsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\UserSettings\DTOs\UserSettingsDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class UserSettingsApi implements UserSettingsApiInterface
{
    private const ENDPOINT = 'context/usersettings';

    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает настройки пользователя.
     *
     * Шаги:
     * 1. Выполняет `GET context/usersettings` через Laravel transport.
     * 2. Гидратирует ссылки на значения по умолчанию и пользовательские параметры.
     * 3. Возвращает ответ как `UserSettingsDto`.
     *
     * @return UserSettingsDto
     */
    public function getUserSettings(): UserSettingsDto
    {
        return UserSettingsDto::fromArray($this->client->send(MoySkladRequest::get(self::ENDPOINT))->array());
    }

    /**
     * Изменяет настройки пользователя.
     *
     * Шаги:
     * 1. Принимает `UserSettingsDto` с изменяемыми настройками.
     * 2. Выполняет `PUT context/usersettings`.
     * 3. Возвращает обновленные настройки как `UserSettingsDto`.
     *
     * @return UserSettingsDto
     */
    public function updateUserSettings(UserSettingsDto $settings): UserSettingsDto
    {
        return UserSettingsDto::fromArray($this->client->send(MoySkladRequest::put(
            self::ENDPOINT,
            $settings,
        ))->array());
    }
}
