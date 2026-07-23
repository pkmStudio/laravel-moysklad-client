<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Things;

use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Things\Contracts\ThingsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Things\DTOs\ThingDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Things\DTOs\ThingListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ThingsApi implements ThingsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список серийных номеров.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `order`.
     * 2. Выполняет `GET entity/thing` через Laravel transport.
     * 3. Возвращает ответ как `ThingListDto` с коллекцией `ThingDto` в `rows`.
     *
     * @return ThingListDto
     */
    public function getThings(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $order = null,
    ): ThingListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Thing->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'order' => $order,
            ]),
        ));

        return ThingListDto::fromArray($response->array());
    }

    /**
     * Получает серийный номер по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/thing/{id}`.
     * 2. Выполняет `GET`.
     * 3. Возвращает ответ как `ThingDto`.
     *
     * @return ThingDto
     */
    public function getThingById(string $id): ThingDto
    {
        $response = $this->client->send(MoySkladRequest::get(EntityType::Thing->endpoint()."/{$id}"));

        return ThingDto::fromArray($response->array());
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
