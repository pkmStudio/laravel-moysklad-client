<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `TaxRates` из Remap 1.2.
 */
final readonly class TaxRatesEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать ставку НДС.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/taxrate`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/taxrate` через Laravel transport.
     * 5. Возвращает ответ как `TaxRateDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `TaxRate`.
     * @param string|null $expand Query-параметр `expand`.
     * @return TaxRateDto
     */
    public function createTaxRate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\TaxRateDto
    {
        $response = $this->operation(
            'createTaxRate',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\TaxRateDto::class, $response);
    }

    /**
     * Создать или изменить ставки НДС.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/taxrate/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/taxrate/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `TaxRate`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createTaxRatesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createTaxRatesBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить ставку НДС.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/taxrate/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/taxrate/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteTaxRate(string $id): array
    {
        $response = $this->operation(
            'deleteTaxRate',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить ставки НДС.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/taxrate/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/taxrate/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `TaxRate`.
     * @return DeleteRowResultDto
     */
    public function deleteTaxRatesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteTaxRatesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить ставку НДС по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/taxrate/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/taxrate/{id}` через Laravel transport.
     * 4. Возвращает ответ как `TaxRateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return TaxRateDto
     */
    public function getTaxRateById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\TaxRateDto
    {
        $response = $this->operation(
            'getTaxRateById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\TaxRateDto::class, $response);
    }

    /**
     * Получить список ставок НДС.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/taxrate`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/taxrate` через Laravel transport.
     * 4. Возвращает ответ как `TaxRateListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return TaxRateListDto
     */
    public function getTaxRates(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\TaxRateListDto
    {
        $response = $this->operation(
            'getTaxRates',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\TaxRateListDto::class, $response);
    }

    /**
     * Обновить ставку НДС.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/taxrate/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/taxrate/{id}` через Laravel transport.
     * 5. Возвращает ответ как `TaxRateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `TaxRate`.
     * @param string|null $expand Query-параметр `expand`.
     * @return TaxRateDto
     */
    public function updateTaxRate(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\TaxRateDto
    {
        $response = $this->operation(
            'updateTaxRate',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\TaxRateDto::class, $response);
    }

}
