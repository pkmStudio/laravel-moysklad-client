<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `CustomEntities` из Remap 1.2.
 */
final readonly class CustomEntitiesEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать пользовательский справочник.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customentity`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/customentity` через Laravel transport.
     * 5. Возвращает ответ как `CustomEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CustomEntity`.
     * @return CustomEntityDto
     */
    public function createCustomEntity(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityDto
    {
        $response = $this->operation(
            'createCustomEntity',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityDto::class, $response);
    }

    /**
     * Создать элемент пользовательского справочника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customentity/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/customentity/{id}` через Laravel transport.
     * 5. Возвращает ответ как `CustomEntityElementDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CustomEntityElement`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CustomEntityElementDto
     */
    public function createCustomEntityElement(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityElementDto
    {
        $response = $this->operation(
            'createCustomEntityElement',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityElementDto::class, $response);
    }

    /**
     * Удалить пользовательский справочник.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customentity/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/customentity/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCustomEntity(string $id): array
    {
        $response = $this->operation(
            'deleteCustomEntity',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить элемент пользовательского справочника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customentity/{metadataId}/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/customentity/{metadataId}/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $metadataId Path-параметр `metadataId`.
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCustomEntityElement(string $metadataId, string $id): array
    {
        $response = $this->operation(
            'deleteCustomEntityElement',
            path: ['metadataId' => $metadataId, 'id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Получить элемент пользовательского справочника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customentity/{metadataId}/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/customentity/{metadataId}/{id}` через Laravel transport.
     * 4. Возвращает ответ как `CustomEntityElementDto`.
     *
     * @param string $metadataId Path-параметр `metadataId`.
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CustomEntityElementDto
     */
    public function getCustomEntityElementById(string $metadataId, string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityElementDto
    {
        $response = $this->operation(
            'getCustomEntityElementById',
            path: ['metadataId' => $metadataId, 'id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityElementDto::class, $response);
    }

    /**
     * Получить элементы пользовательского справочника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customentity/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/customentity/{id}` через Laravel transport.
     * 4. Возвращает ответ как `CustomEntityElementListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CustomEntityElementListDto
     */
    public function getCustomEntityElements(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityElementListDto
    {
        $response = $this->operation(
            'getCustomEntityElements',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityElementListDto::class, $response);
    }

    /**
     * Метаданные пользовательского справочника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customentity/{id}/metadata`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/customentity/{id}/metadata` через Laravel transport.
     * 4. Возвращает ответ как `CustomEntityMetadataDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CustomEntityMetadataDto
     */
    public function getCustomEntityMetadata(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityMetadataDto
    {
        $response = $this->operation(
            'getCustomEntityMetadata',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityMetadataDto::class, $response);
    }

    /**
     * Изменить пользовательский справочник.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customentity/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/customentity/{id}` через Laravel transport.
     * 5. Возвращает ответ как `CustomEntityDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CustomEntity`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CustomEntityDto
     */
    public function updateCustomEntity(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityDto
    {
        $response = $this->operation(
            'updateCustomEntity',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityDto::class, $response);
    }

    /**
     * Изменить элемент пользовательского справочника.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/customentity/{metadataId}/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/customentity/{metadataId}/{id}` через Laravel transport.
     * 5. Возвращает ответ как `CustomEntityElementDto`.
     *
     * @param string $metadataId Path-параметр `metadataId`.
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CustomEntityElement`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CustomEntityElementDto
     */
    public function updateCustomEntityElement(string $metadataId, string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityElementDto
    {
        $response = $this->operation(
            'updateCustomEntityElement',
            path: ['metadataId' => $metadataId, 'id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CustomEntityElementDto::class, $response);
    }

}
