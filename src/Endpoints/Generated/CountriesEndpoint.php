<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Countries` из Remap 1.2.
 */
final readonly class CountriesEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать или изменить страны.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/country/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/country/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Country`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createCountriesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createCountriesBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать страну.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/country`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/country` через Laravel transport.
     * 5. Возвращает ответ как `CountryDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Country`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CountryDto
     */
    public function createCountry(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CountryDto
    {
        $response = $this->operation(
            'createCountry',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CountryDto::class, $response);
    }

    /**
     * Удалить страны.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/country/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/country/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Country`.
     * @return DeleteRowResultDto
     */
    public function deleteCountriesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteCountriesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить страну.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/country/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/country/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCountry(string $id): array
    {
        $response = $this->operation(
            'deleteCountry',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Получить список стран.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/country`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/country` через Laravel transport.
     * 4. Возвращает ответ как `CountryListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return CountryListDto
     */
    public function getCountries(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\CountryListDto
    {
        $response = $this->operation(
            'getCountries',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CountryListDto::class, $response);
    }

    /**
     * Получить страну по id.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/country/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/country/{id}` через Laravel transport.
     * 4. Возвращает ответ как `CountryDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CountryDto
     */
    public function getCountryById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CountryDto
    {
        $response = $this->operation(
            'getCountryById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CountryDto::class, $response);
    }

    /**
     * Обновить страну.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/country/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/country/{id}` через Laravel transport.
     * 5. Возвращает ответ как `CountryDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Country`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CountryDto
     */
    public function updateCountry(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CountryDto
    {
        $response = $this->operation(
            'updateCountry',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CountryDto::class, $response);
    }

}
