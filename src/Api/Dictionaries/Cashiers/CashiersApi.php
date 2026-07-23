<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers;

use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\Contracts\CashiersApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\DTOs\CashierDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Cashiers\DTOs\CashierListDto;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class CashiersApi implements CashiersApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список кассиров розничной точки.
     *
     * Шаги:
     * 1. Подставляет `$retailStoreId` в `entity/retailstore/{retailStoreId}/cashiers`.
     * 2. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Возвращает ответ как `CashierListDto` с коллекцией `CashierDto` в `rows`.
     *
     * @return CashierListDto
     */
    public function getCashiers(
        string $retailStoreId,
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): CashierListDto {
        $response = $this->client->send(MoySkladRequest::get(
            $this->endpoint($retailStoreId),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
            ]),
        ));

        return CashierListDto::fromArray($response->array());
    }

    /**
     * Получает кассира розничной точки по ID.
     *
     * Шаги:
     * 1. Подставляет `$retailStoreId` и `$id` в `entity/retailstore/{retailStoreId}/cashiers/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `CashierDto`.
     *
     * @return CashierDto
     */
    public function getCashierById(string $retailStoreId, string $id, ?string $expand = null): CashierDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            $this->endpoint($retailStoreId)."/{$id}",
            $this->query(['expand' => $expand]),
        ));

        return CashierDto::fromArray($response->array());
    }

    private function endpoint(string $retailStoreId): string
    {
        return "entity/retailstore/{$retailStoreId}/cashiers";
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
