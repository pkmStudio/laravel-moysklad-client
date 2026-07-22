<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Things` из Remap 1.2.
 */
final readonly class ThingsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Получить Серийный номер.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/thing/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/thing/{id}` через Laravel transport.
     * 4. Возвращает ответ как `ThingDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return ThingDto
     */
    public function getThingById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\ThingDto
    {
        $response = $this->operation(
            'getThingById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ThingDto::class, $response);
    }

    /**
     * Получить Серийные номера.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/thing`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `order`.
     * 3. Выполняет `GET entity/thing` через Laravel transport.
     * 4. Возвращает ответ как `ThingListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $order Query-параметр `order`.
     * @return ThingListDto
     */
    public function getThings(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\ThingListDto
    {
        $response = $this->operation(
            'getThings',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ThingListDto::class, $response);
    }

}
