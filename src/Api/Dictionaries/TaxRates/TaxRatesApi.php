<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\Contracts\TaxRatesApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\DTOs\TaxRateDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\DTOs\TaxRateListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class TaxRatesApi implements TaxRatesApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список ставок НДС.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/taxrate` через Laravel transport.
     * 3. Возвращает ответ как `TaxRateListDto` с коллекцией `TaxRateDto` в `rows`.
     *
     * @return TaxRateListDto
     */
    public function getTaxRates(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): TaxRateListDto {
        return TaxRateListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::TaxRate->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает ставку НДС.
     *
     * Шаги:
     * 1. Принимает `TaxRateDto` со значением ставки.
     * 2. Выполняет `POST entity/taxrate`.
     * 3. Возвращает созданную ставку НДС как `TaxRateDto`.
     *
     * @return TaxRateDto
     */
    public function createTaxRate(TaxRateDto $taxRate, ?string $expand = null): TaxRateDto
    {
        return TaxRateDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::TaxRate->endpoint(),
            $taxRate,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает ставки НДС пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `TaxRateDto`.
     * 2. Выполняет `POST entity/taxrate/batch`.
     * 3. Возвращает результат как коллекцию `TaxRateDto`.
     *
     * @param MoySkladDtoCollection<TaxRateDto> $taxRates
     * @return MoySkladDtoCollection<TaxRateDto>
     */
    public function createTaxRatesBatch(MoySkladDtoCollection $taxRates, ?string $expand = null): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(TaxRateDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::TaxRate->endpoint().'/batch',
            $taxRates,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает ставку НДС по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/taxrate/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `TaxRateDto`.
     *
     * @return TaxRateDto
     */
    public function getTaxRateById(string $id, ?string $expand = null): TaxRateDto
    {
        return TaxRateDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::TaxRate->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет ставку НДС по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/taxrate/{id}`.
     * 2. Сериализует `TaxRateDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `TaxRateDto`.
     *
     * @return TaxRateDto
     */
    public function updateTaxRate(string $id, TaxRateDto $taxRate, ?string $expand = null): TaxRateDto
    {
        return TaxRateDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::TaxRate->endpoint()."/{$id}",
            $taxRate,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет ставку НДС по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/taxrate/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteTaxRate(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::TaxRate->endpoint()."/{$id}"));
    }

    /**
     * Удаляет ставки НДС пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых ставок НДС.
     * 2. Выполняет `POST entity/taxrate/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<TaxRateDto> $taxRates
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteTaxRatesBatch(MoySkladDtoCollection $taxRates): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::TaxRate->endpoint().'/delete',
            $taxRates,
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
