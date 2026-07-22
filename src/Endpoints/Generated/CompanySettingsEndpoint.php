<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `CompanySettings` из Remap 1.2.
 */
final readonly class CompanySettingsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Получить настройки компании.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `context/companysettings`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET context/companysettings` через Laravel transport.
     * 4. Возвращает ответ как `CompanySettingsDto`.
     *
     * @return CompanySettingsDto
     */
    public function getCompanySettings(): \PkmStudio\MoySkladClient\DTOs\Generated\CompanySettingsDto
    {
        $response = $this->operation(
            'getCompanySettings',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CompanySettingsDto::class, $response);
    }

    /**
     * Получить метаданные настроек компании.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `context/companysettings/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET context/companysettings/metadata` через Laravel transport.
     * 4. Возвращает ответ как `CompanySettingsMetadataDto`.
     *
     * @return CompanySettingsMetadataDto
     */
    public function getCompanySettingsMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\CompanySettingsMetadataDto
    {
        $response = $this->operation(
            'getCompanySettingsMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CompanySettingsMetadataDto::class, $response);
    }

    /**
     * Изменить настройки компании.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `context/companysettings`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT context/companysettings` через Laravel transport.
     * 5. Возвращает ответ как `CompanySettingsDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CompanySettings`.
     * @return CompanySettingsDto
     */
    public function updateCompanySettings(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\CompanySettingsDto
    {
        $response = $this->operation(
            'updateCompanySettings',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CompanySettingsDto::class, $response);
    }

}
