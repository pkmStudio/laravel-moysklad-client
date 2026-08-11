<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\Contracts\RetailStoresApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\DTOs\RetailStoreDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\DTOs\RetailStoreListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class RetailStoresApi implements RetailStoresApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список точек продаж.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/retailstore` через Laravel transport.
     * 3. Возвращает ответ как `RetailStoreListDto` с коллекцией `RetailStoreDto` в `rows`.
     *
     * @return RetailStoreListDto
     */
    public function getRetailStores(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): RetailStoreListDto {
        return RetailStoreListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::RetailStore->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Получает точку продаж по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/retailstore/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `RetailStoreDto`.
     *
     * @return RetailStoreDto
     */
    public function getRetailStoreById(string $id, ?string $expand = null): RetailStoreDto
    {
        return RetailStoreDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::RetailStore->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает точку продаж.
     *
     * Шаги:
     * 1. Принимает `RetailStoreDto` с полями точки продаж.
     * 2. Выполняет `POST entity/retailstore`.
     * 3. Возвращает созданную точку продаж как `RetailStoreDto`.
     *
     * @return RetailStoreDto
     */
    public function createRetailStore(RetailStoreDto $retailStore, ?string $expand = null): RetailStoreDto
    {
        return RetailStoreDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::RetailStore->endpoint(),
            $retailStore,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет точки продаж пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `RetailStoreDto`.
     * 2. Выполняет `POST entity/retailstore/batch`.
     * 3. Возвращает результат как коллекцию `RetailStoreDto`.
     *
     * @param MoySkladDtoCollection<RetailStoreDto> $retailStores
     * @return MoySkladDtoCollection<RetailStoreDto>
     */
    public function createRetailStoresBatch(MoySkladDtoCollection $retailStores, ?string $expand = null): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(RetailStoreDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::RetailStore->endpoint().'/batch',
            $retailStores,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет точку продаж по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/retailstore/{id}`.
     * 2. Сериализует `RetailStoreDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `RetailStoreDto`.
     *
     * @return RetailStoreDto
     */
    public function updateRetailStore(string $id, RetailStoreDto $retailStore, ?string $expand = null): RetailStoreDto
    {
        return RetailStoreDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::RetailStore->endpoint()."/{$id}",
            $retailStore,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет точку продаж по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/retailstore/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteRetailStore(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::RetailStore->endpoint()."/{$id}"));
    }

    /**
     * Удаляет точки продаж пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых точек продаж.
     * 2. Выполняет `POST entity/retailstore/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<RetailStoreDto> $retailStores
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteRetailStoresBatch(MoySkladDtoCollection $retailStores): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::RetailStore->endpoint().'/delete',
            $retailStores,
        ))->array());
    }

    /**
     * Получает мастер-точки продаж для указанной точки.
     *
     * Шаги:
     * 1. Подставляет `$retailStoreId` в `entity/retailstore/{retailStoreId}/masterRetailStores`.
     * 2. Собирает query-параметры списка.
     * 3. Возвращает ответ как `RetailStoreListDto`.
     *
     * @return RetailStoreListDto
     */
    public function getMasterRetailStores(
        string $retailStoreId,
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): RetailStoreListDto {
        return RetailStoreListDto::fromArray($this->client->send(MoySkladRequest::get(
            $this->masterEndpoint($retailStoreId),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Добавляет мастер-точку продаж.
     *
     * Шаги:
     * 1. Подставляет `$retailStoreId` в `entity/retailstore/{retailStoreId}/masterRetailStores`.
     * 2. Сериализует `RetailStoreDto` мастер-точки.
     * 3. Выполняет POST-запрос и возвращает `RetailStoreDto`.
     *
     * @return RetailStoreDto
     */
    public function addMasterRetailStore(
        string $retailStoreId,
        RetailStoreDto $retailStore,
        ?string $expand = null,
    ): RetailStoreDto {
        return RetailStoreDto::fromArray($this->client->send(MoySkladRequest::post(
            $this->masterEndpoint($retailStoreId),
            $retailStore,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    private function masterEndpoint(string $retailStoreId): string
    {
        return EntityType::RetailStore->endpoint()."/{$retailStoreId}/masterRetailStores";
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
