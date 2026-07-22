<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `SalesChannels` из Remap 1.2.
 */
final readonly class SalesChannelsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Канал продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/saleschannel`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/saleschannel` через Laravel transport.
     * 5. Возвращает ответ как `SalesChannelDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `SalesChannel`.
     * @param string|null $expand Query-параметр `expand`.
     * @return SalesChannelDto
     */
    public function createSalesChannel(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\SalesChannelDto
    {
        $response = $this->operation(
            'createSalesChannel',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SalesChannelDto::class, $response);
    }

    /**
     * Создать или изменить Каналы продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/saleschannel/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/saleschannel/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `SalesChannel`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createSalesChannelsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createSalesChannelsBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить Канал продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/saleschannel/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/saleschannel/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteSalesChannel(string $id): array
    {
        $response = $this->operation(
            'deleteSalesChannel',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить Каналы продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/saleschannel/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/saleschannel/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `SalesChannel`.
     * @return DeleteRowResultDto
     */
    public function deleteSalesChannelsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteSalesChannelsBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить Канал продаж по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/saleschannel/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/saleschannel/{id}` через Laravel transport.
     * 4. Возвращает ответ как `SalesChannelDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return SalesChannelDto
     */
    public function getSalesChannelById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\SalesChannelDto
    {
        $response = $this->operation(
            'getSalesChannelById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SalesChannelDto::class, $response);
    }

    /**
     * Получить Каналы продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/saleschannel`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/saleschannel` через Laravel transport.
     * 4. Возвращает ответ как `SalesChannelListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return SalesChannelListDto
     */
    public function getSalesChannels(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\SalesChannelListDto
    {
        $response = $this->operation(
            'getSalesChannels',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SalesChannelListDto::class, $response);
    }

    /**
     * Обновить Канал продаж.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/saleschannel/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/saleschannel/{id}` через Laravel transport.
     * 5. Возвращает ответ как `SalesChannelDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `SalesChannel`.
     * @param string|null $expand Query-параметр `expand`.
     * @return SalesChannelDto
     */
    public function updateSalesChannel(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\SalesChannelDto
    {
        $response = $this->operation(
            'updateSalesChannel',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SalesChannelDto::class, $response);
    }

}
