<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Uoms;

use PkmStudio\MoySkladClient\Api\Dictionaries\Uoms\Contracts\UomsApiInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Uoms\DTOs\UomDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Uoms\DTOs\UomListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class UomsApi implements UomsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список единиц измерения.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/uom` через Laravel transport.
     * 3. Возвращает ответ как `UomListDto` с коллекцией `UomDto` в `rows`.
     *
     * @return UomListDto
     */
    public function getUoms(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): UomListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Uom->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
            ]),
        ));

        return UomListDto::fromArray($response->array());
    }

    /**
     * Получает единицу измерения по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/uom/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `UomDto`.
     *
     * @return UomDto
     */
    public function getUomById(string $id, ?string $expand = null): UomDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Uom->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ));

        return UomDto::fromArray($response->array());
    }

    /**
     * Создает единицу измерения.
     *
     * Шаги:
     * 1. Принимает `UomDto` с полями единицы измерения.
     * 2. Сериализует DTO в JSON payload.
     * 3. Выполняет `POST entity/uom`.
     * 4. Возвращает созданную единицу измерения как `UomDto`.
     *
     * @return UomDto
     */
    public function createUom(UomDto $uom, ?string $expand = null): UomDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Uom->endpoint(),
            $uom,
            $this->query(['expand' => $expand]),
        ));

        return UomDto::fromArray($response->array());
    }

    /**
     * Создает или обновляет единицы измерения пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `UomDto`.
     * 2. Сериализует коллекцию в JSON-массив до 1000 элементов.
     * 3. Выполняет `POST entity/uom/batch`.
     * 4. Возвращает результат как коллекцию `UomDto`.
     *
     * @return MoySkladDtoCollection<UomDto>
     */
    public function createUomsBatch(MoySkladDtoCollection $uoms, ?string $expand = null): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Uom->endpoint().'/batch',
            $uoms,
            $this->query(['expand' => $expand]),
        ));

        return MoySkladDtoCollection::fromBatchRows(UomDto::class, $response->array());
    }

    /**
     * Обновляет единицу измерения по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/uom/{id}`.
     * 2. Сериализует `UomDto` в JSON payload.
     * 3. Выполняет `PUT entity/uom/{id}`.
     * 4. Возвращает обновленную единицу измерения как `UomDto`.
     *
     * @return UomDto
     */
    public function updateUom(string $id, UomDto $uom, ?string $expand = null): UomDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Uom->endpoint()."/{$id}",
            $uom,
            $this->query(['expand' => $expand]),
        ));

        return UomDto::fromArray($response->array());
    }

    /**
     * Удаляет единицу измерения по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/uom/{id}`.
     * 2. Выполняет `DELETE entity/uom/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteUom(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Uom->endpoint()."/{$id}"));
    }

    /**
     * Удаляет единицы измерения пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых единиц измерения.
     * 2. Выполняет `POST entity/uom/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteUomsBatch(MoySkladDtoCollection $uoms): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Uom->endpoint().'/delete',
            $uoms,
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
