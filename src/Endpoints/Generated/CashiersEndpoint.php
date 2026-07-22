<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Cashiers` из Remap 1.2.
 */
final readonly class CashiersEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Получить Кассира.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailstore/{retailStoreId}/cashiers/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/retailstore/{retailStoreId}/cashiers/{id}` через Laravel transport.
     * 4. Возвращает ответ как `CashierDto`.
     *
     * @param string $retailStoreId Path-параметр `retailStoreId`.
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CashierDto
     */
    public function getCashierById(string $retailStoreId, string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CashierDto
    {
        $response = $this->operation(
            'getCashierById',
            path: ['retailStoreId' => $retailStoreId, 'id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CashierDto::class, $response);
    }

    /**
     * Получить Кассиров.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailstore/{retailStoreId}/cashiers`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/retailstore/{retailStoreId}/cashiers` через Laravel transport.
     * 4. Возвращает ответ как `CashierListDto`.
     *
     * @param string $retailStoreId Path-параметр `retailStoreId`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return CashierListDto
     */
    public function getCashiers(string $retailStoreId, int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\CashierListDto
    {
        $response = $this->operation(
            'getCashiers',
            path: ['retailStoreId' => $retailStoreId],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CashierListDto::class, $response);
    }

}
