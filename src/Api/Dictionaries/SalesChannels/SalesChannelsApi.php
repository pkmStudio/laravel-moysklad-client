<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\Contracts\SalesChannelsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\DTOs\SalesChannelDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\DTOs\SalesChannelListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class SalesChannelsApi implements SalesChannelsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список каналов продаж.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/saleschannel` через Laravel transport.
     * 3. Возвращает ответ как `SalesChannelListDto` с коллекцией `SalesChannelDto` в `rows`.
     *
     * @return SalesChannelListDto
     */
    public function getSalesChannels(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): SalesChannelListDto {
        return SalesChannelListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::SalesChannel->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает канал продаж.
     *
     * Шаги:
     * 1. Принимает `SalesChannelDto` с именем и типом канала продаж.
     * 2. Выполняет `POST entity/saleschannel`.
     * 3. Возвращает созданный канал продаж как `SalesChannelDto`.
     *
     * @return SalesChannelDto
     */
    public function createSalesChannel(SalesChannelDto $salesChannel, ?string $expand = null): SalesChannelDto
    {
        return SalesChannelDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::SalesChannel->endpoint(),
            $salesChannel,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает каналы продаж пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `SalesChannelDto`.
     * 2. Выполняет `POST entity/saleschannel/batch`.
     * 3. Возвращает результат как коллекцию `SalesChannelDto`.
     *
     * @param MoySkladDtoCollection<SalesChannelDto> $salesChannels
     * @return MoySkladDtoCollection<SalesChannelDto>
     */
    public function createSalesChannelsBatch(
        MoySkladDtoCollection $salesChannels,
        ?string $expand = null,
    ): MoySkladDtoCollection {
        return MoySkladDtoCollection::fromBatchRows(SalesChannelDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::SalesChannel->endpoint().'/batch',
            $salesChannels,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает канал продаж по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/saleschannel/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `SalesChannelDto`.
     *
     * @return SalesChannelDto
     */
    public function getSalesChannelById(string $id, ?string $expand = null): SalesChannelDto
    {
        return SalesChannelDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::SalesChannel->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет канал продаж по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/saleschannel/{id}`.
     * 2. Сериализует `SalesChannelDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `SalesChannelDto`.
     *
     * @return SalesChannelDto
     */
    public function updateSalesChannel(
        string $id,
        SalesChannelDto $salesChannel,
        ?string $expand = null,
    ): SalesChannelDto {
        return SalesChannelDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::SalesChannel->endpoint()."/{$id}",
            $salesChannel,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет канал продаж по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/saleschannel/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteSalesChannel(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::SalesChannel->endpoint()."/{$id}"));
    }

    /**
     * Удаляет каналы продаж пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых каналов продаж.
     * 2. Выполняет `POST entity/saleschannel/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<SalesChannelDto> $salesChannels
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteSalesChannelsBatch(MoySkladDtoCollection $salesChannels): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::SalesChannel->endpoint().'/delete',
            $salesChannels,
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
