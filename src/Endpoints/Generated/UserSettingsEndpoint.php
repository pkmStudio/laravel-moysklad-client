<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `UserSettings` из Remap 1.2.
 */
final readonly class UserSettingsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Получить настройки пользователя.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `context/usersettings`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET context/usersettings` через Laravel transport.
     * 4. Возвращает ответ как `UserSettingsDto`.
     *
     * @return UserSettingsDto
     */
    public function getUserSettings(): \PkmStudio\MoySkladClient\DTOs\Generated\UserSettingsDto
    {
        $response = $this->operation(
            'getUserSettings',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\UserSettingsDto::class, $response);
    }

    /**
     * Изменить настройки пользователя.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `context/usersettings`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT context/usersettings` через Laravel transport.
     * 5. Возвращает ответ как `UserSettingsDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `UserSettings`.
     * @return UserSettingsDto
     */
    public function updateUserSettings(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\UserSettingsDto
    {
        $response = $this->operation(
            'updateUserSettings',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\UserSettingsDto::class, $response);
    }

}
