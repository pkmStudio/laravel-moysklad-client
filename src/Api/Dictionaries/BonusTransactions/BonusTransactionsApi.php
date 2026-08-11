<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\Contracts\BonusTransactionsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\DTOs\BonusTransactionDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\DTOs\BonusTransactionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class BonusTransactionsApi implements BonusTransactionsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список бонусных операций.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/bonustransaction` через Laravel transport.
     * 3. Возвращает ответ как `BonusTransactionListDto` с коллекцией `BonusTransactionDto` в `rows`.
     *
     * @return BonusTransactionListDto
     */
    public function getBonusTransactions(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): BonusTransactionListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::BonusTransaction->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
            ]),
        ));

        return BonusTransactionListDto::fromArray($response->array());
    }

    /**
     * Получает бонусную операцию по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/bonustransaction/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `BonusTransactionDto`.
     *
     * @return BonusTransactionDto
     */
    public function getBonusTransactionById(string $id, ?string $expand = null): BonusTransactionDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::BonusTransaction->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ));

        return BonusTransactionDto::fromArray($response->array());
    }

    /**
     * Создает одну бонусную операцию или создает/обновляет операции пачкой.
     *
     * Шаги:
     * 1. Принимает `BonusTransactionDto` или коллекцию `BonusTransactionDto`.
     * 2. Сериализует payload в JSON объект или JSON-массив.
     * 3. Выполняет `POST entity/bonustransaction`.
     * 4. Возвращает `BonusTransactionDto` для одиночного ответа или коллекцию DTO для batch-ответа.
     *
     * @param BonusTransactionDto|MoySkladDtoCollection<BonusTransactionDto> $bonusTransaction
     * @return BonusTransactionDto|MoySkladDtoCollection<BonusTransactionDto>
     */
    public function createBonusTransaction(
        BonusTransactionDto|MoySkladDtoCollection $bonusTransaction,
        ?string $expand = null,
    ): BonusTransactionDto|MoySkladDtoCollection {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::BonusTransaction->endpoint(),
            $bonusTransaction,
            $this->query(['expand' => $expand]),
        ));

        $data = $response->array();

        return array_is_list($data)
            ? MoySkladDtoCollection::fromBatchRows(BonusTransactionDto::class, $data)
            : BonusTransactionDto::fromArray($data);
    }

    /**
     * Обновляет бонусную операцию по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/bonustransaction/{id}`.
     * 2. Сериализует `BonusTransactionDto` в JSON payload.
     * 3. Выполняет `PUT entity/bonustransaction/{id}`.
     * 4. Возвращает обновленную бонусную операцию как `BonusTransactionDto`.
     *
     * @return BonusTransactionDto
     */
    public function updateBonusTransaction(
        string $id,
        BonusTransactionDto $bonusTransaction,
        ?string $expand = null,
    ): BonusTransactionDto {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::BonusTransaction->endpoint()."/{$id}",
            $bonusTransaction,
            $this->query(['expand' => $expand]),
        ));

        return BonusTransactionDto::fromArray($response->array());
    }

    /**
     * Удаляет бонусную операцию по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/bonustransaction/{id}`.
     * 2. Выполняет `DELETE entity/bonustransaction/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteBonusTransaction(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::BonusTransaction->endpoint()."/{$id}"));
    }

    /**
     * Удаляет бонусные операции пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых бонусных операций.
     * 2. Выполняет `POST entity/bonustransaction/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<BonusTransactionDto> $bonusTransactions
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteBonusTransactionsBatch(MoySkladDtoCollection $bonusTransactions): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::BonusTransaction->endpoint().'/delete',
            $bonusTransactions,
        ));

        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $response->array());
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
