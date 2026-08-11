<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\Contracts\ExpenseItemsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\DTOs\ExpenseItemDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\DTOs\ExpenseItemListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ExpenseItemsApi implements ExpenseItemsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список статей расходов.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/expenseitem` через Laravel transport.
     * 3. Возвращает ответ как `ExpenseItemListDto` с коллекцией `ExpenseItemDto` в `rows`.
     *
     * @return ExpenseItemListDto
     */
    public function getExpenseItems(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ExpenseItemListDto {
        return ExpenseItemListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ExpenseItem->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает статью расходов.
     *
     * Шаги:
     * 1. Принимает `ExpenseItemDto` с именем статьи расходов.
     * 2. Выполняет `POST entity/expenseitem`.
     * 3. Возвращает созданную статью расходов как `ExpenseItemDto`.
     *
     * @return ExpenseItemDto
     */
    public function createExpenseItem(ExpenseItemDto $expenseItem, ?string $expand = null): ExpenseItemDto
    {
        return ExpenseItemDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::ExpenseItem->endpoint(),
            $expenseItem,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает статьи расходов пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `ExpenseItemDto`.
     * 2. Выполняет `POST entity/expenseitem/batch`.
     * 3. Возвращает результат как коллекцию `ExpenseItemDto`.
     *
     * @param MoySkladDtoCollection<ExpenseItemDto> $expenseItems
     * @return MoySkladDtoCollection<ExpenseItemDto>
     */
    public function createExpenseItemsBatch(
        MoySkladDtoCollection $expenseItems,
        ?string $expand = null,
    ): MoySkladDtoCollection {
        return MoySkladDtoCollection::fromBatchRows(ExpenseItemDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ExpenseItem->endpoint().'/batch',
            $expenseItems,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает статью расходов по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/expenseitem/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `ExpenseItemDto`.
     *
     * @return ExpenseItemDto
     */
    public function getExpenseItemById(string $id, ?string $expand = null): ExpenseItemDto
    {
        return ExpenseItemDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ExpenseItem->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет статью расходов по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/expenseitem/{id}`.
     * 2. Сериализует `ExpenseItemDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `ExpenseItemDto`.
     *
     * @return ExpenseItemDto
     */
    public function updateExpenseItem(
        string $id,
        ExpenseItemDto $expenseItem,
        ?string $expand = null,
    ): ExpenseItemDto {
        return ExpenseItemDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::ExpenseItem->endpoint()."/{$id}",
            $expenseItem,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет статью расходов по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/expenseitem/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteExpenseItem(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::ExpenseItem->endpoint()."/{$id}"));
    }

    /**
     * Удаляет статьи расходов пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых статей расходов.
     * 2. Выполняет `POST entity/expenseitem/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<ExpenseItemDto> $expenseItems
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteExpenseItemsBatch(MoySkladDtoCollection $expenseItems): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ExpenseItem->endpoint().'/delete',
            $expenseItems,
        ))->array());
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    private function query(array $query): array
    {
        return array_filter(array_map(
            static fn (mixed $value): mixed => $value instanceof \Stringable ? (string) $value : $value,
            $query,
        ), static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}
