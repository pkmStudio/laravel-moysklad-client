<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Notifications` из Remap 1.2.
 */
final readonly class NotificationsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Получить настройки уведомлений.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `notification/settings`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET notification/settings` через Laravel transport.
     * 4. Возвращает ответ как `NotificationSettingsDto`.
     *
     * @return NotificationSettingsDto
     */
    public function getNotificationSettings(): \PkmStudio\MoySkladClient\DTOs\Generated\NotificationSettingsDto
    {
        $response = $this->operation(
            'getNotificationSettings',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\NotificationSettingsDto::class, $response);
    }

    /**
     * Изменить настройки уведомлений.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `notification/settings`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT notification/settings` через Laravel transport.
     * 5. Возвращает ответ как `NotificationSettingsDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `NotificationSettings`.
     * @return NotificationSettingsDto
     */
    public function updateNotificationSettings(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\NotificationSettingsDto
    {
        $response = $this->operation(
            'updateNotificationSettings',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\NotificationSettingsDto::class, $response);
    }

}
