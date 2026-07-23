<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Dictionaries\CompanySettings\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;
use PkmStudio\MoySkladClient\Dictionaries\CompanySettings\DTOs\CompanySettingsDto;
use PkmStudio\MoySkladClient\Dictionaries\CompanySettings\DTOs\CompanySettingsMetadataDto;
use PkmStudio\MoySkladClient\Dictionaries\CompanySettings\DTOs\SubscriptionDto;

/**
 * Контракт SDK-style API для группы `dictionaries/companysettings`.
 */
interface CompanySettingsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает настройки компании.
     */
    public function getCompanySettings(): CompanySettingsDto;

    /**
     * Обновляет настройки компании.
     */
    public function updateCompanySettings(CompanySettingsDto $settings): CompanySettingsDto;

    /**
     * Получает metadata настроек компании.
     */
    public function getCompanySettingsMetadata(): CompanySettingsMetadataDto;

    /**
     * Получает подписку компании.
     */
    public function getSubscription(): SubscriptionDto;
}
