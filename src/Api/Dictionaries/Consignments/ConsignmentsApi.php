<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Consignments;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\Contracts\ConsignmentsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\DTOs\ConsignmentDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\DTOs\ConsignmentListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ConsignmentsApi implements ConsignmentsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список партий.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/consignment` через Laravel transport.
     * 3. Возвращает ответ как `ConsignmentListDto` с коллекцией `ConsignmentDto` в `rows`.
     *
     * @return ConsignmentListDto
     */
    public function getConsignments(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ConsignmentListDto {
        return ConsignmentListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Consignment->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает партию.
     *
     * Шаги:
     * 1. Принимает `ConsignmentDto` с `assortment` и `label` или `expiryDate`.
     * 2. Выполняет `POST entity/consignment`.
     * 3. Возвращает созданную партию как `ConsignmentDto`.
     *
     * @return ConsignmentDto
     */
    public function createConsignment(ConsignmentDto $consignment, ?string $expand = null): ConsignmentDto
    {
        return ConsignmentDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Consignment->endpoint(),
            $consignment,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет партии пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `ConsignmentDto`.
     * 2. Выполняет `POST entity/consignment/batch`.
     * 3. Возвращает результат как коллекцию `ConsignmentDto`.
     *
     * @param MoySkladDtoCollection<ConsignmentDto> $consignments
     * @return MoySkladDtoCollection<ConsignmentDto>
     */
    public function createConsignmentsBatch(
        MoySkladDtoCollection $consignments,
        ?string $expand = null,
    ): MoySkladDtoCollection {
        return MoySkladDtoCollection::fromBatchRows(ConsignmentDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Consignment->endpoint().'/batch',
            $consignments,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает партию по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/consignment/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `ConsignmentDto`.
     *
     * @return ConsignmentDto
     */
    public function getConsignmentById(string $id, ?string $expand = null): ConsignmentDto
    {
        return ConsignmentDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Consignment->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет партию по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/consignment/{id}`.
     * 2. Сериализует `ConsignmentDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `ConsignmentDto`.
     *
     * @return ConsignmentDto
     */
    public function updateConsignment(
        string $id,
        ConsignmentDto $consignment,
        ?string $expand = null,
    ): ConsignmentDto {
        return ConsignmentDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Consignment->endpoint()."/{$id}",
            $consignment,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет партию по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/consignment/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteConsignment(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Consignment->endpoint()."/{$id}"));
    }

    /**
     * Удаляет партии пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых партий.
     * 2. Выполняет `POST entity/consignment/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<ConsignmentDto> $consignments
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteConsignmentsBatch(MoySkladDtoCollection $consignments): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Consignment->endpoint().'/delete',
            $consignments,
        ))->array());
    }

    /**
     * Получает metadata партий.
     *
     * Шаги:
     * 1. Выполняет `GET entity/consignment/metadata`.
     * 2. Гидратирует metadata и список доп. полей.
     * 3. Возвращает `MetadataDto`.
     */
    public function getConsignmentMetadata(): MetadataDto
    {
        return MetadataDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Consignment->endpoint().'/metadata',
        ))->array());
    }

    /**
     * Получает metadata доп. полей партий.
     *
     * Шаги:
     * 1. Передает параметры пагинации.
     * 2. Выполняет `GET entity/consignment/metadata/attributes`.
     * 3. Возвращает `AttributeMetaInfoListDto`.
     */
    public function getConsignmentMetadataAttributes(int $limit = 1000, int $offset = 0): AttributeMetaInfoListDto
    {
        return AttributeMetaInfoListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Consignment->endpoint().'/metadata/attributes',
            $this->query(['limit' => $limit, 'offset' => $offset]),
        ))->array());
    }

    /**
     * Создает metadata доп. поле партии.
     *
     * Шаги:
     * 1. Принимает `AttributeMetaInfoDto`.
     * 2. Выполняет `POST entity/consignment/metadata/attributes`.
     * 3. Возвращает созданное описание поля.
     */
    public function createConsignmentMetadataAttribute(AttributeMetaInfoDto $attribute): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Consignment->endpoint().'/metadata/attributes',
            $attribute,
        ))->array());
    }

    /**
     * Получает metadata доп. поле партии по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в URI.
     * 2. Выполняет `GET entity/consignment/metadata/attributes/{id}`.
     * 3. Возвращает описание поля как `AttributeMetaInfoDto`.
     */
    public function getConsignmentMetadataAttributeById(string $id): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Consignment->endpoint()."/metadata/attributes/{$id}",
        ))->array());
    }

    /**
     * Обновляет metadata доп. поле партии.
     *
     * Шаги:
     * 1. Подставляет `$id` в URI.
     * 2. Выполняет `PUT entity/consignment/metadata/attributes/{id}`.
     * 3. Возвращает обновленное описание поля как `AttributeMetaInfoDto`.
     */
    public function updateConsignmentMetadataAttribute(
        string $id,
        AttributeMetaInfoDto $attribute,
    ): AttributeMetaInfoDto {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Consignment->endpoint()."/metadata/attributes/{$id}",
            $attribute,
        ))->array());
    }

    /**
     * Удаляет metadata доп. поле партии.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/consignment/metadata/attributes/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteConsignmentMetadataAttribute(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Consignment->endpoint()."/metadata/attributes/{$id}",
        ));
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
