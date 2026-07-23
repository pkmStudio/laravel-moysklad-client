<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\PriceTypes\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\PriceTypes\DTOs\PriceTypeDto;

/**
 * Контракт SDK-style API для группы `dictionaries/pricetypes`.
 */
interface PriceTypesApiInterface extends MoySkladApiInterface
{
    /**
     * Получает все типы цен.
     *
     * @return MoySkladDtoCollection<PriceTypeDto>
     */
    public function getPriceTypes(): MoySkladDtoCollection;

    /**
     * Создает или обновляет типы цен пачкой.
     *
     * @return MoySkladDtoCollection<PriceTypeDto>
     */
    public function createPriceTypesBatch(MoySkladDtoCollection $priceTypes): MoySkladDtoCollection;

    /**
     * Получает тип цены по умолчанию.
     */
    public function getDefaultPriceType(): PriceTypeDto;

    /**
     * Получает тип цены по ID.
     */
    public function getPriceTypeById(string $id): PriceTypeDto;
}
