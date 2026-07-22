<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `EmissionOrders` из Remap 1.2.
 */
final readonly class EmissionOrdersEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Заказ кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/emissionorder` через Laravel transport.
     * 5. Возвращает ответ как `EmissionOrderDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `EmissionOrder`.
     * @param string|null $expand Query-параметр `expand`.
     * @return EmissionOrderDto
     */
    public function createEmissionOrder(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderDto
    {
        $response = $this->operation(
            'createEmissionOrder',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderDto::class, $response);
    }

    /**
     * Массовое создание и обновление Заказов кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/emissionorder/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `EmissionOrder`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createEmissionOrderBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createEmissionOrderBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать и обновить позицию Заказа кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder/{id}/positions`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/emissionorder/{id}/positions` через Laravel transport.
     * 5. Возвращает ответ как `EmissionOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `EmissionOrderPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return EmissionOrderPositionDto
     */
    public function createEmissionOrderPosition(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderPositionDto
    {
        $response = $this->operation(
            'createEmissionOrderPosition',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderPositionDto::class, $response);
    }

    /**
     * Массовое создание и обновление позиций Заказа кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder/{id}/positions/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/emissionorder/{id}/positions/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `EmissionOrderPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createEmissionOrderPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createEmissionOrderPositions',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить отдельный статус Заказа кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/emissionorder/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteEmissionOrderMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteEmissionOrderMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Получить Заказ кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/emissionorder/{id}` через Laravel transport.
     * 4. Возвращает ответ как `EmissionOrderDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return EmissionOrderDto
     */
    public function getEmissionOrderById(string $id, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderDto
    {
        $response = $this->operation(
            'getEmissionOrderById',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderDto::class, $response);
    }

    /**
     * Получить список Заказов кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`, `fields`.
     * 3. Выполняет `GET entity/emissionorder` через Laravel transport.
     * 4. Возвращает ответ как `EmissionOrderListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return EmissionOrderListDto
     */
    public function getEmissionOrderList(int $limit = 1000, int $offset = 0, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderListDto
    {
        $response = $this->operation(
            'getEmissionOrderList',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderListDto::class, $response);
    }

    /**
     * Метаданные Заказов кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/emissionorder/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @return DocumentMetadataDto
     */
    public function getEmissionOrderMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getEmissionOrderMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Отдельный статус Заказа кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/emissionorder/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getEmissionOrderMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getEmissionOrderMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Получить позицию Заказа кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/emissionorder/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `EmissionOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return EmissionOrderPositionDto
     */
    public function getEmissionOrderPositionById(string $id, string $positionId, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderPositionDto
    {
        $response = $this->operation(
            'getEmissionOrderPositionById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderPositionDto::class, $response);
    }

    /**
     * Получить позиции Заказа кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder/{id}/positions`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`, `fields`.
     * 3. Выполняет `GET entity/emissionorder/{id}/positions` через Laravel transport.
     * 4. Возвращает ответ как `EmissionOrderPositionListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return EmissionOrderPositionListDto
     */
    public function getEmissionOrderPositions(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderPositionListDto
    {
        $response = $this->operation(
            'getEmissionOrderPositions',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderPositionListDto::class, $response);
    }

    /**
     * Изменить Заказ кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/emissionorder/{id}` через Laravel transport.
     * 5. Возвращает ответ как `EmissionOrderDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `EmissionOrder`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return EmissionOrderDto
     */
    public function updateEmissionOrder(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderDto
    {
        $response = $this->operation(
            'updateEmissionOrder',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderDto::class, $response);
    }

    /**
     * Обновить отдельный статус Заказа кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/emissionorder/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateEmissionOrderMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateEmissionOrderMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Изменить позицию Заказа кодов маркировки.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/emissionorder/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/emissionorder/{id}/positions/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `EmissionOrderPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `EmissionOrderPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return EmissionOrderPositionDto
     */
    public function updateEmissionOrderPosition(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderPositionDto
    {
        $response = $this->operation(
            'updateEmissionOrderPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\EmissionOrderPositionDto::class, $response);
    }

}
