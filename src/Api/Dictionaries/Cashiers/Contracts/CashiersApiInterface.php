<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\DTOs\CashierDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\DTOs\CashierListDto;

/**
 * Контракт SDK-style API для группы `dictionaries/cashiers`.
 */
interface CashiersApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список кассиров розничной точки.
     */
    public function getCashiers(
        string $retailStoreId,
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): CashierListDto;

    /**
     * Получает кассира розничной точки по ID.
     */
    public function getCashierById(string $retailStoreId, string $id, ?string $expand = null): CashierDto;
}
