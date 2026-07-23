<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Groups;

use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Groups\Contracts\GroupsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Groups\DTOs\GroupDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Groups\DTOs\GroupListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class GroupsApi implements GroupsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список отделов.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/group` через Laravel transport.
     * 3. Возвращает ответ как `GroupListDto` с коллекцией `GroupDto` в `rows`.
     *
     * @return GroupListDto
     */
    public function getGroups(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): GroupListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Group->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
            ]),
        ));

        return GroupListDto::fromArray($response->array());
    }

    /**
     * Получает отдел по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/group/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `GroupDto`.
     *
     * @return GroupDto
     */
    public function getGroupById(string $id, ?string $expand = null): GroupDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Group->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ));

        return GroupDto::fromArray($response->array());
    }

    /**
     * Создает отдел.
     *
     * Шаги:
     * 1. Принимает `GroupDto` с названием отдела.
     * 2. Сериализует DTO в JSON payload.
     * 3. Выполняет `POST entity/group`.
     * 4. Возвращает созданный отдел как `GroupDto`.
     *
     * @return GroupDto
     */
    public function createGroup(GroupDto $group, ?string $expand = null): GroupDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Group->endpoint(),
            $group,
            $this->query(['expand' => $expand]),
        ));

        return GroupDto::fromArray($response->array());
    }

    /**
     * Обновляет отдел по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/group/{id}`.
     * 2. Сериализует `GroupDto` в JSON payload.
     * 3. Выполняет `PUT entity/group/{id}`.
     * 4. Возвращает обновленный отдел как `GroupDto`.
     *
     * @return GroupDto
     */
    public function updateGroup(string $id, GroupDto $group, ?string $expand = null): GroupDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Group->endpoint()."/{$id}",
            $group,
            $this->query(['expand' => $expand]),
        ));

        return GroupDto::fromArray($response->array());
    }

    /**
     * Удаляет отдел по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/group/{id}`.
     * 2. Выполняет `DELETE entity/group/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteGroup(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Group->endpoint()."/{$id}"));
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
