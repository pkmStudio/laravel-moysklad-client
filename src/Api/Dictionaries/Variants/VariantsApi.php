<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Variants;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\Contracts\VariantsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantCharacteristicDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantCharacteristicListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantMetadataDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class VariantsApi implements VariantsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список модификаций.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `fields`, `order`.
     * 2. Выполняет `GET entity/variant` через Laravel transport.
     * 3. Возвращает ответ как `VariantListDto` с коллекцией `VariantDto` в `rows`.
     *
     * @return VariantListDto
     */
    public function getVariants(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $fields = null,
        ?string $order = null,
    ): VariantListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Variant->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'fields' => $fields,
                'order' => $order,
            ]),
        ));

        return VariantListDto::fromArray($response->array());
    }

    /**
     * Получает модификацию по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/variant/{id}`.
     * 2. Передает query-параметры `expand` и `fields`, если они заданы.
     * 3. Возвращает ответ как `VariantDto`.
     *
     * @return VariantDto
     */
    public function getVariantById(string $id, ?string $expand = null, ?string $fields = null): VariantDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Variant->endpoint()."/{$id}",
            $this->query(['expand' => $expand, 'fields' => $fields]),
        ));

        return VariantDto::fromArray($response->array());
    }

    /**
     * Создает модификацию.
     *
     * Шаги:
     * 1. Принимает `VariantDto` с полями модификации.
     * 2. Сериализует DTO в JSON payload.
     * 3. Выполняет `POST entity/variant`.
     * 4. Возвращает созданную модификацию как `VariantDto`.
     *
     * @return VariantDto
     */
    public function createVariant(VariantDto $variant, ?string $expand = null): VariantDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Variant->endpoint(),
            $variant,
            $this->query(['expand' => $expand]),
        ));

        return VariantDto::fromArray($response->array());
    }

    /**
     * Создает или обновляет модификации пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `VariantDto`.
     * 2. Сериализует коллекцию в JSON-массив до 1000 элементов.
     * 3. Выполняет `POST entity/variant/batch`.
     * 4. Возвращает результат как коллекцию `VariantDto`.
     *
     * @return MoySkladDtoCollection<VariantDto>
     */
    public function createVariantsBatch(MoySkladDtoCollection $variants, ?string $expand = null): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Variant->endpoint().'/batch',
            $variants,
            $this->query(['expand' => $expand]),
        ));

        return MoySkladDtoCollection::fromBatchRows(VariantDto::class, $response->array());
    }

    /**
     * Обновляет модификацию по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/variant/{id}`.
     * 2. Сериализует `VariantDto` в JSON payload.
     * 3. Выполняет `PUT entity/variant/{id}`.
     * 4. Возвращает обновленную модификацию как `VariantDto`.
     *
     * @return VariantDto
     */
    public function updateVariant(string $id, VariantDto $variant, ?string $expand = null): VariantDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Variant->endpoint()."/{$id}",
            $variant,
            $this->query(['expand' => $expand]),
        ));

        return VariantDto::fromArray($response->array());
    }

    /**
     * Удаляет модификацию по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/variant/{id}`.
     * 2. Выполняет `DELETE entity/variant/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteVariant(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Variant->endpoint()."/{$id}"));
    }

    /**
     * Удаляет модификации пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых модификаций.
     * 2. Выполняет `POST entity/variant/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteVariantsBatch(MoySkladDtoCollection $variants): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Variant->endpoint().'/delete',
            $variants,
        ));

        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $response->array());
    }

    /**
     * Получает metadata модификаций.
     *
     * Шаги:
     * 1. Выполняет `GET entity/variant/metadata`.
     * 2. Гидратирует `meta` справочника и список характеристик.
     * 3. Возвращает ответ как `VariantMetadataDto`.
     *
     * @return VariantMetadataDto
     */
    public function getVariantMetadata(): VariantMetadataDto
    {
        $response = $this->client->send(MoySkladRequest::get(EntityType::Variant->endpoint().'/metadata'));

        return VariantMetadataDto::fromArray($response->array());
    }

    /**
     * Получает список характеристик модификаций.
     *
     * Шаги:
     * 1. Выполняет `GET entity/variant/metadata/characteristics`.
     * 2. Гидратирует коллекцию характеристик модификаций.
     * 3. Возвращает ответ как `VariantCharacteristicListDto`.
     *
     * @return VariantCharacteristicListDto
     */
    public function getVariantCharacteristics(): VariantCharacteristicListDto
    {
        $response = $this->client->send(MoySkladRequest::get(EntityType::Variant->endpoint().'/metadata/characteristics'));

        return VariantCharacteristicListDto::fromArray($response->array());
    }

    /**
     * Получает характеристику модификаций по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/variant/metadata/characteristics/{id}`.
     * 2. Выполняет `GET`.
     * 3. Возвращает ответ как `VariantCharacteristicDto`.
     *
     * @return VariantCharacteristicDto
     */
    public function getVariantCharacteristicById(string $id): VariantCharacteristicDto
    {
        $response = $this->client->send(MoySkladRequest::get(EntityType::Variant->endpoint()."/metadata/characteristics/{$id}"));

        return VariantCharacteristicDto::fromArray($response->array());
    }

    /**
     * Создает характеристику модификаций.
     *
     * Шаги:
     * 1. Принимает `VariantCharacteristicDto` с описанием характеристики.
     * 2. Выполняет `POST entity/variant/metadata/characteristics`.
     * 3. Возвращает созданную характеристику как `VariantCharacteristicDto`.
     *
     * @return VariantCharacteristicDto
     */
    public function createVariantCharacteristic(VariantCharacteristicDto $characteristic): VariantCharacteristicDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Variant->endpoint().'/metadata/characteristics',
            $characteristic,
        ));

        return VariantCharacteristicDto::fromArray($response->array());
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
