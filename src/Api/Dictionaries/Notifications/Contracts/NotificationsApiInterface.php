<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\Contracts;

use PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\DTOs\NotificationSettingsDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/notifications`.
 */
interface NotificationsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает настройки уведомлений текущего пользователя.
     */
    public function getNotificationSettings(): NotificationSettingsDto;

    /**
     * Изменяет настройки уведомлений текущего пользователя.
     */
    public function updateNotificationSettings(NotificationSettingsDto $settings): NotificationSettingsDto;
}
