<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Organizations` из Remap 1.2.
 */
final readonly class OrganizationsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать юрлицо.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/organization` через Laravel transport.
     * 5. Возвращает ответ как `OrganizationDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Organization`.
     * @param string|null $expand Query-параметр `expand`.
     * @return OrganizationDto
     */
    public function createOrganization(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\OrganizationDto
    {
        $response = $this->operation(
            'createOrganization',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\OrganizationDto::class, $response);
    }

    /**
     * Создать доп. поле юрлица.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/organization/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createOrganizationMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createOrganizationMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать или изменить юрлица.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/organization/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Organization`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createOrganizationsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createOrganizationsBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить юрлицо.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/organization/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteOrganization(string $id): array
    {
        $response = $this->operation(
            'deleteOrganization',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить счёт юрлица.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/{id}/accounts/{accountId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/organization/{id}/accounts/{accountId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $accountId Path-параметр `accountId`.
     * @return array<string, mixed>
     */
    public function deleteOrganizationAccount(string $id, string $accountId): array
    {
        $response = $this->operation(
            'deleteOrganizationAccount',
            path: ['id' => $id, 'accountId' => $accountId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить счета юрлица.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/{id}/accounts/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/organization/{id}/accounts/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Account`.
     * @return DeleteRowResultDto
     */
    public function deleteOrganizationAccountsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteOrganizationAccountsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить отдельное доп. поле юрлица.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/organization/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteOrganizationMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteOrganizationMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить юрлица.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/organization/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Organization`.
     * @return DeleteRowResultDto
     */
    public function deleteOrganizationsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteOrganizationsBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить счёт юрлица по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/{id}/accounts/{accountId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/organization/{id}/accounts/{accountId}` через Laravel transport.
     * 4. Возвращает ответ как `AccountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $accountId Path-параметр `accountId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return AccountDto
     */
    public function getOrganizationAccountById(string $id, string $accountId, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\AccountDto
    {
        $response = $this->operation(
            'getOrganizationAccountById',
            path: ['id' => $id, 'accountId' => $accountId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AccountDto::class, $response);
    }

    /**
     * Получить счета юрлица.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/{id}/accounts`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/organization/{id}/accounts` через Laravel transport.
     * 4. Возвращает ответ как `ContextDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return ContextDto
     */
    public function getOrganizationAccounts(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\ContextDto
    {
        $response = $this->operation(
            'getOrganizationAccounts',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ContextDto::class, $response);
    }

    /**
     * Получить юрлицо по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/organization/{id}` через Laravel transport.
     * 4. Возвращает ответ как `OrganizationDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return OrganizationDto
     */
    public function getOrganizationById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\OrganizationDto
    {
        $response = $this->operation(
            'getOrganizationById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\OrganizationDto::class, $response);
    }

    /**
     * Получить метаданные юрлиц.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/metadata`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/organization/metadata` через Laravel transport.
     * 4. Возвращает ответ как `MetadataDto`.
     *
     * @param string|null $expand Query-параметр `expand`.
     * @return MetadataDto
     */
    public function getOrganizationMetadata(?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto
    {
        $response = $this->operation(
            'getOrganizationMetadata',
            path: [],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto::class, $response);
    }

    /**
     * Получить доп. поле юрлица по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/organization/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getOrganizationMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getOrganizationMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Получить доп. поля юрлиц.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/organization/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getOrganizationMetadataAttributes(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getOrganizationMetadataAttributes',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Получить список юрлиц.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/organization` через Laravel transport.
     * 4. Возвращает ответ как `OrganizationListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return OrganizationListDto
     */
    public function getOrganizations(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\OrganizationListDto
    {
        $response = $this->operation(
            'getOrganizations',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\OrganizationListDto::class, $response);
    }

    /**
     * Обновить юрлицо.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/organization/{id}` через Laravel transport.
     * 5. Возвращает ответ как `OrganizationDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Organization`.
     * @param string|null $expand Query-параметр `expand`.
     * @return OrganizationDto
     */
    public function updateOrganization(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\OrganizationDto
    {
        $response = $this->operation(
            'updateOrganization',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\OrganizationDto::class, $response);
    }

    /**
     * Обновить счёт юрлица.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/{id}/accounts/{accountId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/organization/{id}/accounts/{accountId}` через Laravel transport.
     * 5. Возвращает ответ как `AccountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $accountId Path-параметр `accountId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Account`.
     * @param string|null $expand Query-параметр `expand`.
     * @return AccountDto
     */
    public function updateOrganizationAccount(string $id, string $accountId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\AccountDto
    {
        $response = $this->operation(
            'updateOrganizationAccount',
            path: ['id' => $id, 'accountId' => $accountId],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AccountDto::class, $response);
    }

    /**
     * Изменить счета юрлица.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/{id}/accounts`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/organization/{id}/accounts` через Laravel transport.
     * 5. Возвращает ответ как `AccountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Account`.
     * @return AccountDto
     */
    public function updateOrganizationAccounts(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AccountDto
    {
        $response = $this->operation(
            'updateOrganizationAccounts',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AccountDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле юрлица.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/organization/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/organization/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateOrganizationMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateOrganizationMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

}
