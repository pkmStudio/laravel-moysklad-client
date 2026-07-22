<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Consignments` из Remap 1.2.
 */
final readonly class ConsignmentsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать партию.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/consignment` через Laravel transport.
     * 5. Возвращает ответ как `ConsignmentDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Consignment`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ConsignmentDto
     */
    public function createConsignment(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ConsignmentDto
    {
        $response = $this->operation(
            'createConsignment',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ConsignmentDto::class, $response);
    }

    /**
     * Создать доп. поле партии.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/consignment/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createConsignmentMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createConsignmentMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать или изменить партии.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/consignment/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Consignment`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createConsignmentsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createConsignmentsBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить партию.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/consignment/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteConsignment(string $id): array
    {
        $response = $this->operation(
            'deleteConsignment',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить доп. поле партии.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/consignment/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteConsignmentMetadataAttribute(string $id): array
    {
        $response = $this->operation(
            'deleteConsignmentMetadataAttribute',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить партии.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/consignment/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Consignment`.
     * @return DeleteRowResultDto
     */
    public function deleteConsignmentsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteConsignmentsBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить партию по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/consignment/{id}` через Laravel transport.
     * 4. Возвращает ответ как `ConsignmentDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ConsignmentDto
     */
    public function getConsignmentById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ConsignmentDto
    {
        $response = $this->operation(
            'getConsignmentById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ConsignmentDto::class, $response);
    }

    /**
     * Получить метаданные партий.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/consignment/metadata` через Laravel transport.
     * 4. Возвращает ответ как `MetadataDto`.
     *
     * @return MetadataDto
     */
    public function getConsignmentMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto
    {
        $response = $this->operation(
            'getConsignmentMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto::class, $response);
    }

    /**
     * Получить доп. поле партии по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/consignment/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getConsignmentMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getConsignmentMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Получить доп. поля партий.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/consignment/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @return AttributeMetaInfoListDto
     */
    public function getConsignmentMetadataAttributes(): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getConsignmentMetadataAttributes',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Получить список партий.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/consignment` через Laravel transport.
     * 4. Возвращает ответ как `ConsignmentListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return ConsignmentListDto
     */
    public function getConsignments(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\ConsignmentListDto
    {
        $response = $this->operation(
            'getConsignments',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ConsignmentListDto::class, $response);
    }

    /**
     * Обновить партию.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/consignment/{id}` через Laravel transport.
     * 5. Возвращает ответ как `ConsignmentDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Consignment`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ConsignmentDto
     */
    public function updateConsignment(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ConsignmentDto
    {
        $response = $this->operation(
            'updateConsignment',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ConsignmentDto::class, $response);
    }

    /**
     * Обновить доп. поле партии.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/consignment/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/consignment/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateConsignmentMetadataAttribute(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateConsignmentMetadataAttribute',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

}
