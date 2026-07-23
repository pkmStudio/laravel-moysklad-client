<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\Contracts;

use PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\DTOs\SalePlatformDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\DTOs\SalePlatformListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/saleplatforms`.
 */
interface SalePlatformsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список площадок для продаж.
     */
    public function getSalePlatforms(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
    ): SalePlatformListDto;

    /**
     * Получает площадку для продаж по ID.
     */
    public function getSalePlatformById(string $id): SalePlatformDto;
}
