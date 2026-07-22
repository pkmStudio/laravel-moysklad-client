<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Groups` из Remap 1.2.
 */
final readonly class GroupsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать группу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/group`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/group` через Laravel transport.
     * 5. Возвращает ответ как `GroupDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Group`.
     * @param string|null $expand Query-параметр `expand`.
     * @return GroupDto
     */
    public function createGroup(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\GroupDto
    {
        $response = $this->operation(
            'createGroup',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\GroupDto::class, $response);
    }

    /**
     * Удалить группу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/group/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/group/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteGroup(string $id): array
    {
        $response = $this->operation(
            'deleteGroup',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Получить группу по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/group/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/group/{id}` через Laravel transport.
     * 4. Возвращает ответ как `GroupDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return GroupDto
     */
    public function getGroupById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\GroupDto
    {
        $response = $this->operation(
            'getGroupById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\GroupDto::class, $response);
    }

    /**
     * Получить список групп.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/group`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/group` через Laravel transport.
     * 4. Возвращает ответ как `GroupListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return GroupListDto
     */
    public function getGroups(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\GroupListDto
    {
        $response = $this->operation(
            'getGroups',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\GroupListDto::class, $response);
    }

    /**
     * Обновить группу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/group/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/group/{id}` через Laravel transport.
     * 5. Возвращает ответ как `GroupDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Group`.
     * @param string|null $expand Query-параметр `expand`.
     * @return GroupDto
     */
    public function updateGroup(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\GroupDto
    {
        $response = $this->operation(
            'updateGroup',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\GroupDto::class, $response);
    }

}
