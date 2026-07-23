<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Notifications;

use PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\Contracts\NotificationsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Notifications\DTOs\NotificationSettingsDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class NotificationsApi implements NotificationsApiInterface
{
    private const ENDPOINT = 'notification/settings';

    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает настройки уведомлений текущего пользователя.
     *
     * Шаги:
     * 1. Выполняет `GET notification/settings` через Laravel transport.
     * 2. Гидратирует группы уведомлений и вложенные настройки каналов доставки.
     * 3. Возвращает ответ как `NotificationSettingsDto`.
     *
     * @return NotificationSettingsDto
     */
    public function getNotificationSettings(): NotificationSettingsDto
    {
        return NotificationSettingsDto::fromArray($this->client->send(MoySkladRequest::get(self::ENDPOINT))->array());
    }

    /**
     * Изменяет настройки уведомлений текущего пользователя.
     *
     * Шаги:
     * 1. Принимает `NotificationSettingsDto` с изменяемыми группами и каналами.
     * 2. Выполняет `PUT notification/settings`.
     * 3. Возвращает обновленные настройки как `NotificationSettingsDto`.
     *
     * @return NotificationSettingsDto
     */
    public function updateNotificationSettings(NotificationSettingsDto $settings): NotificationSettingsDto
    {
        return NotificationSettingsDto::fromArray($this->client->send(MoySkladRequest::put(
            self::ENDPOINT,
            $settings,
        ))->array());
    }
}
