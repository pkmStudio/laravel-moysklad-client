<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings;

use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\Contracts\CompanySettingsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\DTOs\CompanySettingsDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\DTOs\CompanySettingsMetadataDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CompanySettings\DTOs\SubscriptionDto;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class CompanySettingsApi implements CompanySettingsApiInterface
{
    private const string ENDPOINT = 'context/companysettings';

    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает настройки компании.
     *
     * Шаги:
     * 1. Выполняет `GET context/companysettings` через Laravel transport.
     * 2. Гидратирует стандартную валюту и коллекцию типов цен.
     * 3. Возвращает ответ как `CompanySettingsDto`.
     *
     * @return CompanySettingsDto
     */
    public function getCompanySettings(): CompanySettingsDto
    {
        $response = $this->client->send(MoySkladRequest::get(self::ENDPOINT));

        return CompanySettingsDto::fromArray($response->array());
    }

    /**
     * Обновляет настройки компании.
     *
     * Шаги:
     * 1. Принимает `CompanySettingsDto` с настройками компании.
     * 2. Выполняет `PUT context/companysettings`.
     * 3. Возвращает обновленные настройки как `CompanySettingsDto`.
     *
     * @return CompanySettingsDto
     */
    public function updateCompanySettings(CompanySettingsDto $settings): CompanySettingsDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            self::ENDPOINT,
            $settings,
        ));

        return CompanySettingsDto::fromArray($response->array());
    }

    /**
     * Получает metadata настроек компании.
     *
     * Шаги:
     * 1. Выполняет `GET context/companysettings/metadata`.
     * 2. Гидратирует коллекцию пользовательских справочников.
     * 3. Возвращает ответ как `CompanySettingsMetadataDto`.
     *
     * @return CompanySettingsMetadataDto
     */
    public function getCompanySettingsMetadata(): CompanySettingsMetadataDto
    {
        $response = $this->client->send(MoySkladRequest::get(self::ENDPOINT.'/metadata'));

        return CompanySettingsMetadataDto::fromArray($response->array());
    }

    /**
     * Получает подписку компании.
     *
     * Шаги:
     * 1. Выполняет `GET accountSettings/subscription`.
     * 2. Гидратирует роль, тариф и дату окончания подписки.
     * 3. Возвращает ответ как `SubscriptionDto`.
     *
     * @return SubscriptionDto
     */
    public function getSubscription(): SubscriptionDto
    {
        $response = $this->client->send(MoySkladRequest::get('accountSettings/subscription'));

        return SubscriptionDto::fromArray($response->array());
    }
}
