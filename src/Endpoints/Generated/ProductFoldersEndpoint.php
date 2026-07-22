<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `ProductFolders` из Remap 1.2.
 */
final readonly class ProductFoldersEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать группу товаров.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/productfolder`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/productfolder` через Laravel transport.
     * 5. Возвращает ответ как `ProductFolderDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProductFolder`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProductFolderDto
     */
    public function createProductFolder(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProductFolderDto
    {
        $response = $this->operation(
            'createProductFolder',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProductFolderDto::class, $response);
    }

    /**
     * Создать или изменить группы товаров.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/productfolder/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/productfolder/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProductFolder`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createProductFoldersBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createProductFoldersBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить группу товаров.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/productfolder/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/productfolder/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteProductFolder(string $id): array
    {
        $response = $this->operation(
            'deleteProductFolder',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить группы товаров.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/productfolder/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/productfolder/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProductFolder`.
     * @return DeleteRowResultDto
     */
    public function deleteProductFoldersBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteProductFoldersBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить группу товаров по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/productfolder/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/productfolder/{id}` через Laravel transport.
     * 4. Возвращает ответ как `ProductFolderDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProductFolderDto
     */
    public function getProductFolderById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProductFolderDto
    {
        $response = $this->operation(
            'getProductFolderById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProductFolderDto::class, $response);
    }

    /**
     * Получить список групп товаров.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/productfolder`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/productfolder` через Laravel transport.
     * 4. Возвращает ответ как `ProductFolderListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return ProductFolderListDto
     */
    public function getProductFolders(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProductFolderListDto
    {
        $response = $this->operation(
            'getProductFolders',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProductFolderListDto::class, $response);
    }

    /**
     * Обновить группу товаров.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/productfolder/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/productfolder/{id}` через Laravel transport.
     * 5. Возвращает ответ как `ProductFolderDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProductFolder`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProductFolderDto
     */
    public function updateProductFolder(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProductFolderDto
    {
        $response = $this->operation(
            'updateProductFolder',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProductFolderDto::class, $response);
    }

}
