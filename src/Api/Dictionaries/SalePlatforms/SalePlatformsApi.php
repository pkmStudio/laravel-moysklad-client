<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms;

use PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\Contracts\SalePlatformsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\DTOs\SalePlatformDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalePlatforms\DTOs\SalePlatformListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class SalePlatformsApi implements SalePlatformsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список площадок для продаж.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`.
     * 2. Выполняет `GET entity/saleplatform` через Laravel transport.
     * 3. Возвращает ответ как `SalePlatformListDto` с коллекцией `SalePlatformDto` в `rows`.
     *
     * @return SalePlatformListDto
     */
    public function getSalePlatforms(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
    ): SalePlatformListDto {
        return SalePlatformListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::SalePlatform->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter')),
        ))->array());
    }

    /**
     * Получает площадку для продаж по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/saleplatform/{id}`.
     * 2. Выполняет GET-запрос без дополнительных query-параметров.
     * 3. Возвращает ответ как `SalePlatformDto`.
     *
     * @return SalePlatformDto
     */
    public function getSalePlatformById(string $id): SalePlatformDto
    {
        return SalePlatformDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::SalePlatform->endpoint()."/{$id}",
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
