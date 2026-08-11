<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Countries;

use PkmStudio\MoySkladClient\Api\Dictionaries\Countries\Contracts\CountriesApiInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Countries\DTOs\CountryDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Countries\DTOs\CountryListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class CountriesApi implements CountriesApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список стран.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/country` через Laravel transport.
     * 3. Возвращает ответ как `CountryListDto` с коллекцией `CountryDto` в `rows`.
     *
     * @return CountryListDto
     */
    public function getCountries(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): CountryListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Country->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
            ]),
        ));

        return CountryListDto::fromArray($response->array());
    }

    /**
     * Получает страну по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/country/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `CountryDto`.
     *
     * @return CountryDto
     */
    public function getCountryById(string $id, ?string $expand = null): CountryDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Country->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ));

        return CountryDto::fromArray($response->array());
    }

    /**
     * Создает страну.
     *
     * Шаги:
     * 1. Принимает `CountryDto` с полями страны.
     * 2. Сериализует DTO в JSON payload.
     * 3. Выполняет `POST entity/country`.
     * 4. Возвращает созданную страну как `CountryDto`.
     *
     * @return CountryDto
     */
    public function createCountry(CountryDto $country, ?string $expand = null): CountryDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Country->endpoint(),
            $country,
            $this->query(['expand' => $expand]),
        ));

        return CountryDto::fromArray($response->array());
    }

    /**
     * Создает или обновляет страны пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `CountryDto`.
     * 2. Сериализует коллекцию в JSON-массив до 1000 элементов.
     * 3. Выполняет `POST entity/country/batch`.
     * 4. Возвращает результат как коллекцию `CountryDto`.
     *
     * @return MoySkladDtoCollection<CountryDto>
     */
    public function createCountriesBatch(MoySkladDtoCollection $countries, ?string $expand = null): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Country->endpoint().'/batch',
            $countries,
            $this->query(['expand' => $expand]),
        ));

        return MoySkladDtoCollection::fromBatchRows(CountryDto::class, $response->array());
    }

    /**
     * Обновляет страну по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/country/{id}`.
     * 2. Сериализует `CountryDto` в JSON payload.
     * 3. Выполняет `PUT entity/country/{id}`.
     * 4. Возвращает обновленную страну как `CountryDto`.
     *
     * @return CountryDto
     */
    public function updateCountry(string $id, CountryDto $country, ?string $expand = null): CountryDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Country->endpoint()."/{$id}",
            $country,
            $this->query(['expand' => $expand]),
        ));

        return CountryDto::fromArray($response->array());
    }

    /**
     * Удаляет страну по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/country/{id}`.
     * 2. Выполняет `DELETE entity/country/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteCountry(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Country->endpoint()."/{$id}"));
    }

    /**
     * Удаляет страны пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых стран.
     * 2. Выполняет `POST entity/country/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteCountriesBatch(MoySkladDtoCollection $countries): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Country->endpoint().'/delete',
            $countries,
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
