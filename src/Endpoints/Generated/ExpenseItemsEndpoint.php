<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `ExpenseItems` из Remap 1.2.
 */
final readonly class ExpenseItemsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать статью расходов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/expenseitem`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/expenseitem` через Laravel transport.
     * 5. Возвращает ответ как `ExpenseItemDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ExpenseItem`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ExpenseItemDto
     */
    public function createExpenseItem(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ExpenseItemDto
    {
        $response = $this->operation(
            'createExpenseItem',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ExpenseItemDto::class, $response);
    }

    /**
     * Создать или изменить статьи расходов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/expenseitem/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/expenseitem/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ExpenseItem`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createExpenseItemsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createExpenseItemsBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить статью расходов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/expenseitem/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/expenseitem/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteExpenseItem(string $id): array
    {
        $response = $this->operation(
            'deleteExpenseItem',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить статьи расходов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/expenseitem/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/expenseitem/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ExpenseItem`.
     * @return DeleteRowResultDto
     */
    public function deleteExpenseItemsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteExpenseItemsBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить статью расходов по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/expenseitem/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/expenseitem/{id}` через Laravel transport.
     * 4. Возвращает ответ как `ExpenseItemDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ExpenseItemDto
     */
    public function getExpenseItemById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ExpenseItemDto
    {
        $response = $this->operation(
            'getExpenseItemById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ExpenseItemDto::class, $response);
    }

    /**
     * Получить список статей расходов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/expenseitem`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/expenseitem` через Laravel transport.
     * 4. Возвращает ответ как `ExpenseItemListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return ExpenseItemListDto
     */
    public function getExpenseItems(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\ExpenseItemListDto
    {
        $response = $this->operation(
            'getExpenseItems',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ExpenseItemListDto::class, $response);
    }

    /**
     * Обновить статью расходов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/expenseitem/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/expenseitem/{id}` через Laravel transport.
     * 5. Возвращает ответ как `ExpenseItemDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ExpenseItem`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ExpenseItemDto
     */
    public function updateExpenseItem(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ExpenseItemDto
    {
        $response = $this->operation(
            'updateExpenseItem',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ExpenseItemDto::class, $response);
    }

}
