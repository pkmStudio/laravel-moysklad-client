<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Variants` из Remap 1.2.
 */
final readonly class VariantsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Модификацию.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/variant`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/variant` через Laravel transport.
     * 5. Возвращает ответ как `VariantDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Variant`.
     * @param string|null $expand Query-параметр `expand`.
     * @return VariantDto
     */
    public function createVariant(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\VariantDto
    {
        $response = $this->operation(
            'createVariant',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\VariantDto::class, $response);
    }

    /**
     * Массовое создание и обновление Модификаций.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/variant/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/variant/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Variant`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createVariantsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createVariantsBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить Модификацию.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/variant/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/variant/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteVariant(string $id): array
    {
        $response = $this->operation(
            'deleteVariant',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление Модификаций.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/variant/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/variant/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Variant`.
     * @return DeleteRowResultDto
     */
    public function deleteVariantsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteVariantsBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить Модификацию.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/variant/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/variant/{id}` через Laravel transport.
     * 4. Возвращает ответ как `VariantDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return VariantDto
     */
    public function getVariantById(string $id, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\VariantDto
    {
        $response = $this->operation(
            'getVariantById',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\VariantDto::class, $response);
    }

    /**
     * Метаданные Модификаций.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/variant/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/variant/metadata` через Laravel transport.
     * 4. Возвращает ответ как `VariantMetadataDto`.
     *
     * @return VariantMetadataDto
     */
    public function getVariantMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\VariantMetadataDto
    {
        $response = $this->operation(
            'getVariantMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\VariantMetadataDto::class, $response);
    }

    /**
     * Получить список Модификаций.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/variant`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `fields`, `order`.
     * 3. Выполняет `GET entity/variant` через Laravel transport.
     * 4. Возвращает ответ как `VariantListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @param string|null $order Query-параметр `order`.
     * @return VariantListDto
     */
    public function getVariants(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $fields = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\VariantListDto
    {
        $response = $this->operation(
            'getVariants',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'fields' => $fields, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\VariantListDto::class, $response);
    }

    /**
     * Изменить Модификацию.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/variant/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/variant/{id}` через Laravel transport.
     * 5. Возвращает ответ как `VariantDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Variant`.
     * @param string|null $expand Query-параметр `expand`.
     * @return VariantDto
     */
    public function updateVariant(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\VariantDto
    {
        $response = $this->operation(
            'updateVariant',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\VariantDto::class, $response);
    }

}
