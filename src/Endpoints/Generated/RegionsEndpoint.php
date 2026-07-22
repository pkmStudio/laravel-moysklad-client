<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Regions` из Remap 1.2.
 */
final readonly class RegionsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Получить регион по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/region/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/region/{id}` через Laravel transport.
     * 4. Возвращает ответ как `RegionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RegionDto
     */
    public function getRegionById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RegionDto
    {
        $response = $this->operation(
            'getRegionById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RegionDto::class, $response);
    }

    /**
     * Получить список регионов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/region`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/region` через Laravel transport.
     * 4. Возвращает ответ как `RegionListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return RegionListDto
     */
    public function getRegions(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\RegionListDto
    {
        $response = $this->operation(
            'getRegions',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RegionListDto::class, $response);
    }

}
