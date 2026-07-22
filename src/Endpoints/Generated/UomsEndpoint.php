<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Uoms` из Remap 1.2.
 */
final readonly class UomsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать единицу измерения.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/uom`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/uom` через Laravel transport.
     * 5. Возвращает ответ как `UomDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Uom`.
     * @param string|null $expand Query-параметр `expand`.
     * @return UomDto
     */
    public function createUom(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\UomDto
    {
        $response = $this->operation(
            'createUom',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\UomDto::class, $response);
    }

    /**
     * Создать или изменить единицу измерения.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/uom/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/uom/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Uom`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createUomsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createUomsBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить единицу измерения.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/uom/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/uom/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteUom(string $id): array
    {
        $response = $this->operation(
            'deleteUom',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить единицу измерения.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/uom/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/uom/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Uom`.
     * @return DeleteRowResultDto
     */
    public function deleteUomsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteUomsBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить единицу измерения по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/uom/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/uom/{id}` через Laravel transport.
     * 4. Возвращает ответ как `UomDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return UomDto
     */
    public function getUomById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\UomDto
    {
        $response = $this->operation(
            'getUomById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\UomDto::class, $response);
    }

    /**
     * Получить список единиц измерения.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/uom`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/uom` через Laravel transport.
     * 4. Возвращает ответ как `UomListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return UomListDto
     */
    public function getUoms(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\UomListDto
    {
        $response = $this->operation(
            'getUoms',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\UomListDto::class, $response);
    }

    /**
     * Обновить единицы измерения.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/uom/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/uom/{id}` через Laravel transport.
     * 5. Возвращает ответ как `UomDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Uom`.
     * @param string|null $expand Query-параметр `expand`.
     * @return UomDto
     */
    public function updateUom(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\UomDto
    {
        $response = $this->operation(
            'updateUom',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\UomDto::class, $response);
    }

}
