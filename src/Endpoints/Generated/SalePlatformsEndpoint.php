<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `SalePlatforms` из Remap 1.2.
 */
final readonly class SalePlatformsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Получить Площадку для продаж по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/saleplatform/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/saleplatform/{id}` через Laravel transport.
     * 4. Возвращает ответ как `SalePlatformDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return SalePlatformDto
     */
    public function getSalePlatformById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\SalePlatformDto
    {
        $response = $this->operation(
            'getSalePlatformById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SalePlatformDto::class, $response);
    }

    /**
     * Получить список площадок для продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/saleplatform`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`.
     * 3. Выполняет `GET entity/saleplatform` через Laravel transport.
     * 4. Возвращает ответ как `SalePlatformListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @return SalePlatformListDto
     */
    public function getSalePlatforms(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null): \PkmStudio\MoySkladClient\DTOs\Generated\SalePlatformListDto
    {
        $response = $this->operation(
            'getSalePlatforms',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SalePlatformListDto::class, $response);
    }

}
