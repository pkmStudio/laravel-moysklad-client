<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Currencies;

use PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\Contracts\CurrenciesApiInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\DTOs\CurrencyDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\DTOs\CurrencyListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class CurrenciesApi implements CurrenciesApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список валют.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/currency` через Laravel transport.
     * 3. Возвращает ответ как `CurrencyListDto` с коллекцией `CurrencyDto` в `rows`.
     *
     * @return CurrencyListDto
     */
    public function getCurrencies(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): CurrencyListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Currency->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
            ]),
        ));

        return CurrencyListDto::fromArray($response->array());
    }

    /**
     * Получает валюту по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/currency/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `CurrencyDto`.
     *
     * @return CurrencyDto
     */
    public function getCurrencyById(string $id, ?string $expand = null): CurrencyDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Currency->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ));

        return CurrencyDto::fromArray($response->array());
    }

    /**
     * Создает валюту.
     *
     * Шаги:
     * 1. Принимает `CurrencyDto` с полями валюты.
     * 2. Сериализует DTO в JSON payload.
     * 3. Выполняет `POST entity/currency`.
     * 4. Возвращает созданную валюту как `CurrencyDto`.
     *
     * @return CurrencyDto
     */
    public function createCurrency(CurrencyDto $currency, ?string $expand = null): CurrencyDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Currency->endpoint(),
            $currency,
            $this->query(['expand' => $expand]),
        ));

        return CurrencyDto::fromArray($response->array());
    }

    /**
     * Создает или обновляет валюты пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `CurrencyDto`.
     * 2. Сериализует коллекцию в JSON-массив до 1000 элементов.
     * 3. Выполняет `POST entity/currency/batch`.
     * 4. Возвращает результат как коллекцию `CurrencyDto`.
     *
     * @return MoySkladDtoCollection<CurrencyDto>
     */
    public function createCurrenciesBatch(MoySkladDtoCollection $currencies, ?string $expand = null): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Currency->endpoint().'/batch',
            $currencies,
            $this->query(['expand' => $expand]),
        ));

        return MoySkladDtoCollection::fromBatchRows(CurrencyDto::class, $response->array());
    }

    /**
     * Обновляет валюту по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/currency/{id}`.
     * 2. Сериализует `CurrencyDto` в JSON payload.
     * 3. Выполняет `PUT entity/currency/{id}`.
     * 4. Возвращает обновленную валюту как `CurrencyDto`.
     *
     * @return CurrencyDto
     */
    public function updateCurrency(string $id, CurrencyDto $currency, ?string $expand = null): CurrencyDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Currency->endpoint()."/{$id}",
            $currency,
            $this->query(['expand' => $expand]),
        ));

        return CurrencyDto::fromArray($response->array());
    }

    /**
     * Удаляет валюту по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/currency/{id}`.
     * 2. Выполняет `DELETE entity/currency/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteCurrency(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Currency->endpoint()."/{$id}"));
    }

    /**
     * Удаляет валюты пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых валют.
     * 2. Выполняет `POST entity/currency/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteCurrenciesBatch(MoySkladDtoCollection $currencies): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Currency->endpoint().'/delete',
            $currencies,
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
