<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Organizations;

use PkmStudio\MoySkladClient\Api\Dictionaries\Organizations\Contracts\OrganizationsApiInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Organizations\DTOs\OrganizationDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Organizations\DTOs\OrganizationListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class OrganizationsApi implements OrganizationsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список юрлиц.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/organization` через Laravel transport.
     * 3. Возвращает ответ как `OrganizationListDto` с коллекцией `OrganizationDto` в `rows`.
     *
     * @return OrganizationListDto
     */
    public function getOrganizations(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): OrganizationListDto {
        return OrganizationListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Organization->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Получает юрлицо по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/organization/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `OrganizationDto`.
     *
     * @return OrganizationDto
     */
    public function getOrganizationById(string $id, ?string $expand = null): OrganizationDto
    {
        return OrganizationDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Organization->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает юрлицо.
     *
     * Шаги:
     * 1. Принимает `OrganizationDto` с полями юрлица.
     * 2. Сериализует DTO в JSON payload.
     * 3. Выполняет `POST entity/organization`.
     * 4. Возвращает созданное юрлицо как `OrganizationDto`.
     *
     * @return OrganizationDto
     */
    public function createOrganization(OrganizationDto $organization, ?string $expand = null): OrganizationDto
    {
        return OrganizationDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Organization->endpoint(),
            $organization,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет юрлица пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `OrganizationDto`.
     * 2. Выполняет `POST entity/organization/batch`.
     * 3. Возвращает результат как коллекцию `OrganizationDto`.
     *
     * @return MoySkladDtoCollection<OrganizationDto>
     */
    public function createOrganizationsBatch(
        MoySkladDtoCollection $organizations,
        ?string $expand = null,
    ): MoySkladDtoCollection {
        return MoySkladDtoCollection::fromBatchRows(OrganizationDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Organization->endpoint().'/batch',
            $organizations,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет юрлицо по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/organization/{id}`.
     * 2. Сериализует `OrganizationDto` в JSON payload.
     * 3. Выполняет `PUT entity/organization/{id}`.
     * 4. Возвращает обновленное юрлицо как `OrganizationDto`.
     *
     * @return OrganizationDto
     */
    public function updateOrganization(string $id, OrganizationDto $organization, ?string $expand = null): OrganizationDto
    {
        return OrganizationDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Organization->endpoint()."/{$id}",
            $organization,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет юрлицо по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/organization/{id}`.
     * 2. Выполняет `DELETE entity/organization/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteOrganization(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Organization->endpoint()."/{$id}"));
    }

    /**
     * Удаляет юрлица пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых юрлиц.
     * 2. Выполняет `POST entity/organization/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteOrganizationsBatch(MoySkladDtoCollection $organizations): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Organization->endpoint().'/delete',
            $organizations,
        ))->array());
    }

    /**
     * Получает метаданные юрлиц.
     *
     * Шаги:
     * 1. Выполняет `GET entity/organization/metadata`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает общую `MetadataDto`.
     *
     * @return MetadataDto
     */
    public function getOrganizationMetadata(?string $expand = null): MetadataDto
    {
        return MetadataDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Organization->endpoint().'/metadata',
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает metadata доп. поля юрлиц.
     *
     * Шаги:
     * 1. Передает параметры пагинации.
     * 2. Выполняет `GET entity/organization/metadata/attributes`.
     * 3. Возвращает `AttributeMetaInfoListDto`.
     *
     * @return AttributeMetaInfoListDto
     */
    public function getOrganizationMetadataAttributes(
        int $limit = 1000,
        int $offset = 0,
    ): AttributeMetaInfoListDto {
        return AttributeMetaInfoListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Organization->endpoint().'/metadata/attributes',
            $this->query(compact('limit', 'offset')),
        ))->array());
    }

    /**
     * Создает metadata доп. поле юрлица.
     *
     * Шаги:
     * 1. Принимает `AttributeMetaInfoDto`.
     * 2. Выполняет `POST entity/organization/metadata/attributes`.
     * 3. Возвращает созданное описание поля.
     *
     * @return AttributeMetaInfoDto
     */
    public function createOrganizationMetadataAttribute(AttributeMetaInfoDto $attribute): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Organization->endpoint().'/metadata/attributes',
            $attribute,
        ))->array());
    }

    /**
     * Получает metadata доп. поле юрлица по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в URI.
     * 2. Выполняет `GET entity/organization/metadata/attributes/{id}`.
     * 3. Возвращает описание поля как `AttributeMetaInfoDto`.
     *
     * @return AttributeMetaInfoDto
     */
    public function getOrganizationMetadataAttributeById(string $id): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Organization->endpoint()."/metadata/attributes/{$id}",
        ))->array());
    }

    /**
     * Обновляет metadata доп. поле юрлица по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в URI.
     * 2. Выполняет `PUT entity/organization/metadata/attributes/{id}`.
     * 3. Возвращает обновленное описание поля.
     *
     * @return AttributeMetaInfoDto
     */
    public function updateOrganizationMetadataAttributeById(
        string $id,
        AttributeMetaInfoDto $attribute,
    ): AttributeMetaInfoDto {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Organization->endpoint()."/metadata/attributes/{$id}",
            $attribute,
        ))->array());
    }

    /**
     * Удаляет metadata доп. поле юрлица по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в URI.
     * 2. Выполняет `DELETE entity/organization/metadata/attributes/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteOrganizationMetadataAttributeById(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Organization->endpoint()."/metadata/attributes/{$id}",
        ));
    }

    /**
     * Получает счета юрлица.
     *
     * Шаги:
     * 1. Подставляет `$organizationId` в `entity/organization/{id}/accounts`.
     * 2. Передает параметры пагинации.
     * 3. Возвращает список счетов как `AccountListDto`.
     *
     * @return AccountListDto
     */
    public function getOrganizationAccounts(
        string $organizationId,
        int $limit = 1000,
        int $offset = 0,
    ): AccountListDto {
        return AccountListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Organization->endpoint()."/{$organizationId}/accounts",
            $this->query(compact('limit', 'offset')),
        ))->array());
    }

    /**
     * Создает или изменяет счет юрлица.
     *
     * Шаги:
     * 1. Принимает `AccountDto`.
     * 2. Выполняет `POST entity/organization/{id}/accounts`.
     * 3. Возвращает счет как `AccountDto`.
     *
     * @return AccountDto
     */
    public function updateOrganizationAccounts(string $organizationId, AccountDto $account): AccountDto
    {
        return AccountDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Organization->endpoint()."/{$organizationId}/accounts",
            $account,
        ))->array());
    }

    /**
     * Удаляет счета юрлица пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых счетов.
     * 2. Выполняет `POST entity/organization/{id}/accounts/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteOrganizationAccountsBatch(
        string $organizationId,
        MoySkladDtoCollection $accounts,
    ): MoySkladDtoCollection {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Organization->endpoint()."/{$organizationId}/accounts/delete",
            $accounts,
        ))->array());
    }

    /**
     * Получает счет юрлица по ID.
     *
     * Шаги:
     * 1. Подставляет `$organizationId` и `$accountId`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает счет как `AccountDto`.
     *
     * @return AccountDto
     */
    public function getOrganizationAccountById(
        string $organizationId,
        string $accountId,
        ?string $expand = null,
    ): AccountDto {
        return AccountDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Organization->endpoint()."/{$organizationId}/accounts/{$accountId}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет счет юрлица.
     *
     * Шаги:
     * 1. Подставляет `$organizationId` и `$accountId`.
     * 2. Выполняет `PUT entity/organization/{id}/accounts/{accountId}`.
     * 3. Возвращает обновленный счет как `AccountDto`.
     *
     * @return AccountDto
     */
    public function updateOrganizationAccount(
        string $organizationId,
        string $accountId,
        AccountDto $account,
        ?string $expand = null,
    ): AccountDto {
        return AccountDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Organization->endpoint()."/{$organizationId}/accounts/{$accountId}",
            $account,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет счет юрлица.
     *
     * Шаги:
     * 1. Подставляет `$organizationId` и `$accountId`.
     * 2. Выполняет `DELETE entity/organization/{id}/accounts/{accountId}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteOrganizationAccount(string $organizationId, string $accountId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Organization->endpoint()."/{$organizationId}/accounts/{$accountId}",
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
