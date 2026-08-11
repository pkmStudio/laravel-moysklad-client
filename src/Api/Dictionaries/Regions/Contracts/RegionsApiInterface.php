<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Regions\Contracts;

use PkmStudio\MoySkladClient\Api\Dictionaries\Regions\DTOs\RegionDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Regions\DTOs\RegionListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/regions`.
 */
interface RegionsApiInterface extends MoySkladApiInterface
{
    /**
     * См. RegionsApi::getRegions().
     */
    public function getRegions(int $limit = 1000, int $offset = 0, ?string $search = null, \Stringable|string|null $filter = null, ?string $expand = null, ?string $order = null): RegionListDto;

    /**
     * См. RegionsApi::getRegionById().
     */
    public function getRegionById(string $id, ?string $expand = null): RegionDto;
}
