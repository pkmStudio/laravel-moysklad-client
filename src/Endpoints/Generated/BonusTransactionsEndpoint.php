<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `BonusTransactions` из Remap 1.2.
 */
final readonly class BonusTransactionsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать бонусную операцию.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bonustransaction`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/bonustransaction` через Laravel transport.
     * 5. Возвращает ответ как `BonusTransactionDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `BonusTransaction`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BonusTransactionDto
     */
    public function createBonusTransaction(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BonusTransactionDto
    {
        $response = $this->operation(
            'createBonusTransaction',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BonusTransactionDto::class, $response);
    }

    /**
     * Удалить бонусную операцию.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bonustransaction/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/bonustransaction/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteBonusTransaction(string $id): array
    {
        $response = $this->operation(
            'deleteBonusTransaction',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить бонусные операции.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bonustransaction/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/bonustransaction/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `BonusTransaction`.
     * @return DeleteRowResultDto
     */
    public function deleteBonusTransactionsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteBonusTransactionsBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить бонусную операцию по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bonustransaction/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/bonustransaction/{id}` через Laravel transport.
     * 4. Возвращает ответ как `BonusTransactionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BonusTransactionDto
     */
    public function getBonusTransactionById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BonusTransactionDto
    {
        $response = $this->operation(
            'getBonusTransactionById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BonusTransactionDto::class, $response);
    }

    /**
     * Получить список бонусных операций.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bonustransaction`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/bonustransaction` через Laravel transport.
     * 4. Возвращает ответ как `BonusTransactionDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return BonusTransactionDto
     */
    public function getBonusTransactions(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\BonusTransactionDto
    {
        $response = $this->operation(
            'getBonusTransactions',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BonusTransactionDto::class, $response);
    }

    /**
     * Изменить бонусную операцию.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bonustransaction/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/bonustransaction/{id}` через Laravel transport.
     * 5. Возвращает ответ как `BonusTransactionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `BonusTransaction`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BonusTransactionDto
     */
    public function updateBonusTransaction(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BonusTransactionDto
    {
        $response = $this->operation(
            'updateBonusTransaction',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BonusTransactionDto::class, $response);
    }

}
