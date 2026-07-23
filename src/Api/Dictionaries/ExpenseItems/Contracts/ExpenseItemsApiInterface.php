<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\DTOs\ExpenseItemDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\DTOs\ExpenseItemListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/expenseitems`.
 */
interface ExpenseItemsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список статей расходов.
     */
    public function getExpenseItems(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ExpenseItemListDto;

    /**
     * Создает статью расходов.
     */
    public function createExpenseItem(ExpenseItemDto $expenseItem, ?string $expand = null): ExpenseItemDto;

    /**
     * Создает статьи расходов пачкой.
     *
     * @param MoySkladDtoCollection<ExpenseItemDto> $expenseItems
     * @return MoySkladDtoCollection<ExpenseItemDto>
     */
    public function createExpenseItemsBatch(
        MoySkladDtoCollection $expenseItems,
        ?string $expand = null,
    ): MoySkladDtoCollection;

    /**
     * Получает статью расходов по ID.
     */
    public function getExpenseItemById(string $id, ?string $expand = null): ExpenseItemDto;

    /**
     * Обновляет статью расходов по ID.
     */
    public function updateExpenseItem(
        string $id,
        ExpenseItemDto $expenseItem,
        ?string $expand = null,
    ): ExpenseItemDto;

    /**
     * Удаляет статью расходов по ID.
     */
    public function deleteExpenseItem(string $id): void;

    /**
     * Удаляет статьи расходов пачкой по meta-ссылкам.
     *
     * @param MoySkladDtoCollection<ExpenseItemDto> $expenseItems
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteExpenseItemsBatch(MoySkladDtoCollection $expenseItems): MoySkladDtoCollection;
}
