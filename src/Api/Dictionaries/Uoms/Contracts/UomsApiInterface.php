<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Uoms\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Uoms\DTOs\UomDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Uoms\DTOs\UomListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/uoms`.
 */
interface UomsApiInterface extends MoySkladApiInterface
{
    /**
     * См. UomsApi::getUoms().
     */
    public function getUoms(int $limit = 1000, int $offset = 0, ?string $search = null, \Stringable|string|null $filter = null, ?string $expand = null, ?string $order = null): UomListDto;

    /**
     * См. UomsApi::getUomById().
     */
    public function getUomById(string $id, ?string $expand = null): UomDto;

    /**
     * См. UomsApi::createUom().
     */
    public function createUom(UomDto $uom, ?string $expand = null): UomDto;

    /**
     * См. UomsApi::createUomsBatch().
     */
    public function createUomsBatch(MoySkladDtoCollection $uoms, ?string $expand = null): MoySkladDtoCollection;

    /**
     * См. UomsApi::updateUom().
     */
    public function updateUom(string $id, UomDto $uom, ?string $expand = null): UomDto;

    /**
     * См. UomsApi::deleteUom().
     */
    public function deleteUom(string $id): void;

    /**
     * См. UomsApi::deleteUomsBatch().
     */
    public function deleteUomsBatch(MoySkladDtoCollection $uoms): MoySkladDtoCollection;
}
