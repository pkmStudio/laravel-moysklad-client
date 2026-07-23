<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\UserSettings\Contracts;

use PkmStudio\MoySkladClient\Api\Dictionaries\UserSettings\DTOs\UserSettingsDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/usersettings`.
 */
interface UserSettingsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает настройки пользователя.
     */
    public function getUserSettings(): UserSettingsDto;

    /**
     * Изменяет настройки пользователя.
     */
    public function updateUserSettings(UserSettingsDto $settings): UserSettingsDto;
}
