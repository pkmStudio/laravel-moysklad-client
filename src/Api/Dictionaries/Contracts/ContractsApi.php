<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\Contracts\ContractsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\DTOs\ContractDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\DTOs\ContractListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ContractsApi implements ContractsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список договоров.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/contract` через Laravel transport.
     * 3. Возвращает ответ как `ContractListDto` с коллекцией `ContractDto` в `rows`.
     *
     * @return ContractListDto
     */
    public function getContracts(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ContractListDto {
        return ContractListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Contract->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает договор.
     *
     * Шаги:
     * 1. Принимает `ContractDto` с номером, контрагентом и вашим юрлицом.
     * 2. Выполняет `POST entity/contract`.
     * 3. Возвращает созданный договор как `ContractDto`.
     *
     * @return ContractDto
     */
    public function createContract(ContractDto $contract, ?string $expand = null): ContractDto
    {
        return ContractDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Contract->endpoint(),
            $contract,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет договоры пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `ContractDto`.
     * 2. Выполняет `POST entity/contract/batch`.
     * 3. Возвращает результат как коллекцию `ContractDto`.
     *
     * @param MoySkladDtoCollection<ContractDto> $contracts
     * @return MoySkladDtoCollection<ContractDto>
     */
    public function createContractsBatch(MoySkladDtoCollection $contracts, ?string $expand = null): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(ContractDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Contract->endpoint().'/batch',
            $contracts,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает договор по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/contract/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `ContractDto`.
     *
     * @return ContractDto
     */
    public function getContractById(string $id, ?string $expand = null): ContractDto
    {
        return ContractDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Contract->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет договор по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/contract/{id}`.
     * 2. Сериализует `ContractDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `ContractDto`.
     *
     * @return ContractDto
     */
    public function updateContract(string $id, ContractDto $contract, ?string $expand = null): ContractDto
    {
        return ContractDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Contract->endpoint()."/{$id}",
            $contract,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет договор по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/contract/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteContract(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Contract->endpoint()."/{$id}"));
    }

    /**
     * Удаляет договоры пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых договоров.
     * 2. Выполняет `POST entity/contract/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<ContractDto> $contracts
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteContractsBatch(MoySkladDtoCollection $contracts): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Contract->endpoint().'/delete',
            $contracts,
        ))->array());
    }

    /**
     * Получает metadata договоров.
     *
     * Шаги:
     * 1. Выполняет `GET entity/contract/metadata`.
     * 2. Гидратирует metadata, доп. поля и статусы.
     * 3. Возвращает `MetadataDto`.
     */
    public function getContractMetadata(): MetadataDto
    {
        return MetadataDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Contract->endpoint().'/metadata',
        ))->array());
    }

    /**
     * Получает metadata доп. полей договоров.
     *
     * Шаги:
     * 1. Передает параметры пагинации.
     * 2. Выполняет `GET entity/contract/metadata/attributes`.
     * 3. Возвращает `AttributeMetaInfoListDto`.
     */
    public function getContractMetadataAttributes(int $limit = 1000, int $offset = 0): AttributeMetaInfoListDto
    {
        return AttributeMetaInfoListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Contract->endpoint().'/metadata/attributes',
            $this->query(['limit' => $limit, 'offset' => $offset]),
        ))->array());
    }

    /**
     * Создает metadata доп. поле договора.
     *
     * Шаги:
     * 1. Принимает `AttributeMetaInfoDto`.
     * 2. Выполняет `POST entity/contract/metadata/attributes`.
     * 3. Возвращает созданное описание поля.
     */
    public function createContractMetadataAttribute(AttributeMetaInfoDto $attribute): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Contract->endpoint().'/metadata/attributes',
            $attribute,
        ))->array());
    }

    /**
     * Получает metadata доп. поле договора по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в URI.
     * 2. Выполняет `GET entity/contract/metadata/attributes/{id}`.
     * 3. Возвращает описание поля как `AttributeMetaInfoDto`.
     */
    public function getContractMetadataAttributeById(string $id): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Contract->endpoint()."/metadata/attributes/{$id}",
        ))->array());
    }

    /**
     * Обновляет metadata доп. поле договора.
     *
     * Шаги:
     * 1. Подставляет `$id` в URI.
     * 2. Выполняет `PUT entity/contract/metadata/attributes/{id}`.
     * 3. Возвращает обновленное описание поля как `AttributeMetaInfoDto`.
     */
    public function updateContractMetadataAttribute(string $id, AttributeMetaInfoDto $attribute): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Contract->endpoint()."/metadata/attributes/{$id}",
            $attribute,
        ))->array());
    }

    /**
     * Удаляет metadata доп. поле договора.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/contract/metadata/attributes/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteContractMetadataAttribute(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Contract->endpoint()."/metadata/attributes/{$id}",
        ));
    }

    /**
     * Получает статус metadata договора по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/contract/metadata/states/{id}`.
     * 2. Выполняет GET-запрос.
     * 3. Возвращает статус как `StateDto`.
     */
    public function getContractMetadataStateById(string $id): StateDto
    {
        return StateDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Contract->endpoint()."/metadata/states/{$id}",
        ))->array());
    }

    /**
     * Обновляет статус metadata договора по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/contract/metadata/states/{id}`.
     * 2. Сериализует `StateDto` в JSON payload.
     * 3. Возвращает обновленный статус как `StateDto`.
     */
    public function updateContractMetadataStateById(string $id, StateDto $state): StateDto
    {
        return StateDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Contract->endpoint()."/metadata/states/{$id}",
            $state,
        ))->array());
    }

    /**
     * Удаляет статус metadata договора по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/contract/metadata/states/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteContractMetadataStateById(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Contract->endpoint()."/metadata/states/{$id}",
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
