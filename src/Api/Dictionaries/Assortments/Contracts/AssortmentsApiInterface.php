<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs\AssortmentListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs\AssortmentSettingsDto;

/**
 * Контракт SDK-style API для группы `dictionaries/assortments`.
 */
interface AssortmentsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список ассортимента.
     */
    public function getAssortment(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $groupBy = null,
        ?string $stockMode = null,
        ?string $quantityMode = null,
    ): AssortmentListDto;

    /**
     * Удаляет позиции ассортимента пачкой по meta-ссылкам.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteAssortmentPositionsBatch(MoySkladDtoCollection $assortment): MoySkladDtoCollection;

    /**
     * Получает настройки ассортимента.
     */
    public function getAssortmentSettings(): AssortmentSettingsDto;

    /**
     * Обновляет настройки ассортимента.
     */
    public function updateAssortmentSettings(AssortmentSettingsDto $settings): AssortmentSettingsDto;
}
