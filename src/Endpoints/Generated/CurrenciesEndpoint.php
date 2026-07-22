<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Currencies` из Remap 1.2.
 */
final readonly class CurrenciesEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать или изменить валюту.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/currency/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/currency/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Currency`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createCurrenciesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createCurrenciesBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать валюту.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/currency`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/currency` через Laravel transport.
     * 5. Возвращает ответ как `CurrencyDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Currency`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CurrencyDto
     */
    public function createCurrency(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CurrencyDto
    {
        $response = $this->operation(
            'createCurrency',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CurrencyDto::class, $response);
    }

    /**
     * Удалить валюту.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/currency/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/currency/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Currency`.
     * @return DeleteRowResultDto
     */
    public function deleteCurrenciesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteCurrenciesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить валюту.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/currency/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/currency/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCurrency(string $id): array
    {
        $response = $this->operation(
            'deleteCurrency',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Получить список валют.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/currency`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/currency` через Laravel transport.
     * 4. Возвращает ответ как `CurrencyListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return CurrencyListDto
     */
    public function getCurrencies(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\CurrencyListDto
    {
        $response = $this->operation(
            'getCurrencies',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CurrencyListDto::class, $response);
    }

    /**
     * Получить валюту по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/currency/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/currency/{id}` через Laravel transport.
     * 4. Возвращает ответ как `CurrencyDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CurrencyDto
     */
    public function getCurrencyById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CurrencyDto
    {
        $response = $this->operation(
            'getCurrencyById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CurrencyDto::class, $response);
    }

    /**
     * Обновить валюту.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/currency/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/currency/{id}` через Laravel transport.
     * 5. Возвращает ответ как `CurrencyDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Currency`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CurrencyDto
     */
    public function updateCurrency(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CurrencyDto
    {
        $response = $this->operation(
            'updateCurrency',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CurrencyDto::class, $response);
    }

}
