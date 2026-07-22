<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Bundles` из Remap 1.2.
 */
final readonly class BundlesEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Комплект.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/bundle` через Laravel transport.
     * 5. Возвращает ответ как `BundleDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Bundle`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BundleDto
     */
    public function createBundle(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BundleDto
    {
        $response = $this->operation(
            'createBundle',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BundleDto::class, $response);
    }

    /**
     * Добавить компонент Комплекта.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle/{id}/components`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/bundle/{id}/components` через Laravel transport.
     * 5. Возвращает ответ как `BundleComponentDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `BundleComponent`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BundleComponentDto
     */
    public function createBundleComponents(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BundleComponentDto
    {
        $response = $this->operation(
            'createBundleComponents',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BundleComponentDto::class, $response);
    }

    /**
     * Массовое создание и обновление Комплектов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/bundle/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Bundle`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createBundlesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createBundlesBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить Комплект.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/bundle/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteBundle(string $id): array
    {
        $response = $this->operation(
            'deleteBundle',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить компонент.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle/{id}/components/{componentId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/bundle/{id}/components/{componentId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $componentId Path-параметр `componentId`.
     * @return array<string, mixed>
     */
    public function deleteBundleComponent(string $id, string $componentId): array
    {
        $response = $this->operation(
            'deleteBundleComponent',
            path: ['id' => $id, 'componentId' => $componentId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление компонентов Комплекта.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle/{id}/components/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/bundle/{id}/components/delete` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `BundleComponent`.
     * @return array<string, mixed>
     */
    public function deleteBundleComponentsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'deleteBundleComponentsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Массовое удаление Комплектов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/bundle/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Bundle`.
     * @return DeleteRowResultDto
     */
    public function deleteBundlesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteBundlesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить Комплект.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/bundle/{id}` через Laravel transport.
     * 4. Возвращает ответ как `BundleDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BundleDto
     */
    public function getBundleById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BundleDto
    {
        $response = $this->operation(
            'getBundleById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BundleDto::class, $response);
    }

    /**
     * Получить компонент.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle/{id}/components/{componentId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/bundle/{id}/components/{componentId}` через Laravel transport.
     * 4. Возвращает ответ как `BundleComponentDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $componentId Path-параметр `componentId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BundleComponentDto
     */
    public function getBundleComponentById(string $id, string $componentId, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BundleComponentDto
    {
        $response = $this->operation(
            'getBundleComponentById',
            path: ['id' => $id, 'componentId' => $componentId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BundleComponentDto::class, $response);
    }

    /**
     * Получить компоненты Комплекта.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle/{id}/components`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/bundle/{id}/components` через Laravel transport.
     * 4. Возвращает ответ как `BundleComponentDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return BundleComponentDto
     */
    public function getBundleComponents(string $id, int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\BundleComponentDto
    {
        $response = $this->operation(
            'getBundleComponents',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BundleComponentDto::class, $response);
    }

    /**
     * Получить список комплектов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/bundle` через Laravel transport.
     * 4. Возвращает ответ как `BundleListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return BundleListDto
     */
    public function getBundles(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\BundleListDto
    {
        $response = $this->operation(
            'getBundles',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BundleListDto::class, $response);
    }

    /**
     * Изменить Комплект.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/bundle/{id}` через Laravel transport.
     * 5. Возвращает ответ как `BundleDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Bundle`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BundleDto
     */
    public function updateBundle(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BundleDto
    {
        $response = $this->operation(
            'updateBundle',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BundleDto::class, $response);
    }

    /**
     * Изменить компонент.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bundle/{id}/components/{componentId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/bundle/{id}/components/{componentId}` через Laravel transport.
     * 5. Возвращает ответ как `BundleComponentDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $componentId Path-параметр `componentId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `BundleComponent`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BundleComponentDto
     */
    public function updateBundleComponent(string $id, string $componentId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BundleComponentDto
    {
        $response = $this->operation(
            'updateBundleComponent',
            path: ['id' => $id, 'componentId' => $componentId],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BundleComponentDto::class, $response);
    }

}
