<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities;

use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\Contracts\CustomEntitiesApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs\CustomEntityDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs\CustomEntityElementDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs\CustomEntityElementListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs\CustomEntityMetadataDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class CustomEntitiesApi implements CustomEntitiesApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Создает пользовательский справочник.
     *
     * Шаги:
     * 1. Принимает `CustomEntityDto` с названием справочника.
     * 2. Выполняет `POST entity/customentity`.
     * 3. Возвращает созданный справочник как `CustomEntityDto`.
     *
     * @return CustomEntityDto
     */
    public function createCustomEntity(CustomEntityDto $customEntity): CustomEntityDto
    {
        return CustomEntityDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::CustomEntity->endpoint(),
            $customEntity,
        ))->array());
    }

    /**
     * Обновляет пользовательский справочник по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/customentity/{id}`.
     * 2. Сериализует `CustomEntityDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `CustomEntityDto`.
     *
     * @return CustomEntityDto
     */
    public function updateCustomEntity(string $id, CustomEntityDto $customEntity, ?string $expand = null): CustomEntityDto
    {
        return CustomEntityDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::CustomEntity->endpoint()."/{$id}",
            $customEntity,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет пользовательский справочник по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/customentity/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteCustomEntity(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::CustomEntity->endpoint()."/{$id}"));
    }

    /**
     * Получает metadata пользовательского справочника.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/customentity/{id}/metadata`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `CustomEntityMetadataDto`.
     *
     * @return CustomEntityMetadataDto
     */
    public function getCustomEntityMetadata(string $id, ?string $expand = null): CustomEntityMetadataDto
    {
        return CustomEntityMetadataDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::CustomEntity->endpoint()."/{$id}/metadata",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает элементы пользовательского справочника.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/customentity/{id}`.
     * 2. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Возвращает ответ как `CustomEntityElementListDto`.
     *
     * @return CustomEntityElementListDto
     */
    public function getCustomEntityElements(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): CustomEntityElementListDto {
        return CustomEntityElementListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::CustomEntity->endpoint()."/{$id}",
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает элемент пользовательского справочника.
     *
     * Шаги:
     * 1. Подставляет `$id` справочника в `entity/customentity/{id}`.
     * 2. Сериализует `CustomEntityElementDto` в JSON payload.
     * 3. Выполняет POST-запрос и возвращает созданный элемент.
     *
     * @return CustomEntityElementDto
     */
    public function createCustomEntityElement(
        string $id,
        CustomEntityElementDto $element,
        ?string $expand = null,
    ): CustomEntityElementDto {
        return CustomEntityElementDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::CustomEntity->endpoint()."/{$id}",
            $element,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает элемент пользовательского справочника по ID.
     *
     * Шаги:
     * 1. Подставляет `$metadataId` и `$id` в `entity/customentity/{metadataId}/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `CustomEntityElementDto`.
     *
     * @return CustomEntityElementDto
     */
    public function getCustomEntityElementById(
        string $metadataId,
        string $id,
        ?string $expand = null,
    ): CustomEntityElementDto {
        return CustomEntityElementDto::fromArray($this->client->send(MoySkladRequest::get(
            $this->elementEndpoint($metadataId, $id),
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет элемент пользовательского справочника.
     *
     * Шаги:
     * 1. Подставляет `$metadataId` и `$id` в `entity/customentity/{metadataId}/{id}`.
     * 2. Сериализует `CustomEntityElementDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает обновленный элемент.
     *
     * @return CustomEntityElementDto
     */
    public function updateCustomEntityElement(
        string $metadataId,
        string $id,
        CustomEntityElementDto $element,
        ?string $expand = null,
    ): CustomEntityElementDto {
        return CustomEntityElementDto::fromArray($this->client->send(MoySkladRequest::put(
            $this->elementEndpoint($metadataId, $id),
            $element,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет элемент пользовательского справочника.
     *
     * Шаги:
     * 1. Подставляет `$metadataId` и `$id` в `entity/customentity/{metadataId}/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteCustomEntityElement(string $metadataId, string $id): void
    {
        $this->client->send(MoySkladRequest::delete($this->elementEndpoint($metadataId, $id)));
    }

    private function elementEndpoint(string $metadataId, string $id): string
    {
        return EntityType::CustomEntity->endpoint()."/{$metadataId}/{$id}";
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
