<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Products` из Remap 1.2.
 */
final readonly class ProductsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Добавить файлы к товару.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/files`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/product/{id}/files` через Laravel transport.
     * 5. Возвращает ответ как `FileDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `FileUpload`.
     * @return FileDto
     */
    public function addProductFiles(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\FileDto
    {
        $response = $this->operation(
            'addProductFiles',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FileDto::class, $response);
    }

    /**
     * Добавить изображения к товару.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/images`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/product/{id}/images` через Laravel transport.
     * 5. Возвращает ответ как `ImageDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `FileUpload`.
     * @return ImageDto
     */
    public function addProductImages(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\ImageDto
    {
        $response = $this->operation(
            'addProductImages',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ImageDto::class, $response);
    }

    /**
     * Создать товар.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/product` через Laravel transport.
     * 5. Возвращает ответ как `ProductDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Product`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProductDto
     */
    public function createProduct(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProductDto
    {
        $response = $this->operation(
            'createProduct',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProductDto::class, $response);
    }

    /**
     * Создать НСО товара для склада.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/storebalances`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/product/{id}/storebalances` через Laravel transport.
     * 5. Возвращает ответ как `StoreBalanceDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `StoreBalance`.
     * @return StoreBalanceDto
     */
    public function createProductStoreBalance(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StoreBalanceDto
    {
        $response = $this->operation(
            'createProductStoreBalance',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreBalanceDto::class, $response);
    }

    /**
     * Создать или изменить товары.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/product/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Product`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createProductsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createProductsBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить товар.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/product/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteProduct(string $id): array
    {
        $response = $this->operation(
            'deleteProduct',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить файл товара.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/files/{fileId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/product/{id}/files/{fileId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $fileId Path-параметр `fileId`.
     * @return array<string, mixed>
     */
    public function deleteProductFile(string $id, string $fileId): array
    {
        $response = $this->operation(
            'deleteProductFile',
            path: ['id' => $id, 'fileId' => $fileId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить изображение товара.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/images/{imageId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/product/{id}/images/{imageId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $imageId Path-параметр `imageId`.
     * @return array<string, mixed>
     */
    public function deleteProductImage(string $id, string $imageId): array
    {
        $response = $this->operation(
            'deleteProductImage',
            path: ['id' => $id, 'imageId' => $imageId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление изображений товара.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/images/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/product/{id}/images/delete` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Meta`.
     * @return array<string, mixed>
     */
    public function deleteProductImages(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'deleteProductImages',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить НСО товара по складу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/storebalances/{storeBalanceId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/product/{id}/storebalances/{storeBalanceId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $storeBalanceId Path-параметр `storeBalanceId`.
     * @return array<string, mixed>
     */
    public function deleteProductStoreBalance(string $id, string $storeBalanceId): array
    {
        $response = $this->operation(
            'deleteProductStoreBalance',
            path: ['id' => $id, 'storeBalanceId' => $storeBalanceId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление НСО товара по складам.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/storebalances/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/product/{id}/storebalances/delete` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Meta`.
     * @return array<string, mixed>
     */
    public function deleteProductStoreBalances(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'deleteProductStoreBalances',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить товары.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/product/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Product`.
     * @return DeleteRowResultDto
     */
    public function deleteProductsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteProductsBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить метаданные товаров.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/product/metadata` через Laravel transport.
     * 4. Возвращает ответ как `MetadataDto`.
     *
     * @return MetadataDto
     */
    public function getMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto
    {
        $response = $this->operation(
            'getMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto::class, $response);
    }

    /**
     * Получить товар по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/product/{id}` через Laravel transport.
     * 4. Возвращает ответ как `ProductDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return ProductDto
     */
    public function getProductById(string $id, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProductDto
    {
        $response = $this->operation(
            'getProductById',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProductDto::class, $response);
    }

    /**
     * Получить файлы товара.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/files`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/product/{id}/files` через Laravel transport.
     * 4. Возвращает ответ как `MetaListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return MetaListDto
     */
    public function getProductFiles(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto
    {
        $response = $this->operation(
            'getProductFiles',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto::class, $response);
    }

    /**
     * Получить изображения товара.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/images`.
     * 2. собирает query-параметры: `limit`, `offset`, `fields`.
     * 3. Выполняет `GET entity/product/{id}/images` через Laravel transport.
     * 4. Возвращает ответ как `MetaListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $fields Query-параметр `fields`.
     * @return MetaListDto
     */
    public function getProductImages(string $id, int $limit = 1000, int $offset = 0, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto
    {
        $response = $this->operation(
            'getProductImages',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto::class, $response);
    }

    /**
     * Получить НСО товара по складу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/storebalances/{storeBalanceId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/product/{id}/storebalances/{storeBalanceId}` через Laravel transport.
     * 4. Возвращает ответ как `StoreBalanceDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $storeBalanceId Path-параметр `storeBalanceId`.
     * @return StoreBalanceDto
     */
    public function getProductStoreBalanceById(string $id, string $storeBalanceId): \PkmStudio\MoySkladClient\DTOs\Generated\StoreBalanceDto
    {
        $response = $this->operation(
            'getProductStoreBalanceById',
            path: ['id' => $id, 'storeBalanceId' => $storeBalanceId],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreBalanceDto::class, $response);
    }

    /**
     * Получить НСО товара по складам.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/storebalances`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/product/{id}/storebalances` через Laravel transport.
     * 4. Возвращает ответ как `StoreBalanceListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return StoreBalanceListDto
     */
    public function getProductStoreBalances(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\StoreBalanceListDto
    {
        $response = $this->operation(
            'getProductStoreBalances',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreBalanceListDto::class, $response);
    }

    /**
     * Получить список товаров.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`, `fields`.
     * 3. Выполняет `GET entity/product` через Laravel transport.
     * 4. Возвращает ответ как `ProductListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @param string|null $fields Query-параметр `fields`.
     * @return ProductListDto
     */
    public function getProducts(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProductListDto
    {
        $response = $this->operation(
            'getProducts',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProductListDto::class, $response);
    }

    /**
     * Обновить товар.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/product/{id}` через Laravel transport.
     * 5. Возвращает ответ как `ProductDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Product`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProductDto
     */
    public function updateProduct(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProductDto
    {
        $response = $this->operation(
            'updateProduct',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProductDto::class, $response);
    }

    /**
     * Изменить НСО товара по складу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/product/{id}/storebalances/{storeBalanceId}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/product/{id}/storebalances/{storeBalanceId}` через Laravel transport.
     * 5. Возвращает ответ как `StoreBalanceDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $storeBalanceId Path-параметр `storeBalanceId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `StoreBalance`.
     * @return StoreBalanceDto
     */
    public function updateProductStoreBalance(string $id, string $storeBalanceId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StoreBalanceDto
    {
        $response = $this->operation(
            'updateProductStoreBalance',
            path: ['id' => $id, 'storeBalanceId' => $storeBalanceId],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StoreBalanceDto::class, $response);
    }

}
