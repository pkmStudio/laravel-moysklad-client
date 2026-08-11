<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Regions;

use PkmStudio\MoySkladClient\Api\Dictionaries\Regions\Contracts\RegionsApiInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Regions\DTOs\RegionDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Regions\DTOs\RegionListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class RegionsApi implements RegionsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список регионов.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/region` через Laravel transport.
     * 3. Возвращает ответ как `RegionListDto` с коллекцией `RegionDto` в `rows`.
     *
     * @return RegionListDto
     */
    public function getRegions(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): RegionListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Region->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
            ]),
        ));

        return RegionListDto::fromArray($response->array());
    }

    /**
     * Получает регион по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/region/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `RegionDto`.
     *
     * @return RegionDto
     */
    public function getRegionById(string $id, ?string $expand = null): RegionDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Region->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ));

        return RegionDto::fromArray($response->array());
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
