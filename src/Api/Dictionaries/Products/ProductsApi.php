<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Products;

use PkmStudio\MoySkladClient\Api\Dictionaries\Products\Contracts\ProductsApiInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\ImageDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\ImageListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\StoreBalanceDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\StoreBalanceListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ProductsApi implements ProductsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список товаров.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`, `fields`.
     * 2. Выполняет `GET entity/product` через Laravel transport.
     * 3. Возвращает ответ как `ProductListDto` с коллекцией `ProductDto` в `rows`.
     *
     * @return ProductListDto
     */
    public function getProducts(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $fields = null,
    ): ProductListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Product->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
                'fields' => $fields,
            ]),
        ));

        return ProductListDto::fromArray($response->array());
    }

    /**
     * Получает товар по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/product/{id}`.
     * 2. Передает query-параметры `expand` и `fields`, если они заданы.
     * 3. Возвращает ответ как `ProductDto`.
     *
     * @return ProductDto
     */
    public function getProductById(string $id, ?string $expand = null, ?string $fields = null): ProductDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Product->endpoint()."/{$id}",
            $this->query([
                'expand' => $expand,
                'fields' => $fields,
            ]),
        ));

        return ProductDto::fromArray($response->array());
    }

    /**
     * Создает товар.
     *
     * Шаги:
     * 1. Принимает `ProductDto` с полями товара, разрешенными Remap.
     * 2. Сериализует DTO в JSON payload.
     * 3. Выполняет `POST entity/product`.
     * 4. Возвращает созданный товар как `ProductDto`.
     *
     * @return ProductDto
     */
    public function createProduct(ProductDto $product, ?string $expand = null): ProductDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Product->endpoint(),
            $product,
            $this->query(['expand' => $expand]),
        ));

        return ProductDto::fromArray($response->array());
    }

    /**
     * Создает или обновляет товары пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `ProductDto`.
     * 2. Сериализует коллекцию в JSON-массив до 1000 элементов.
     * 3. Выполняет `POST entity/product/batch`.
     * 4. Возвращает результат как коллекцию `ProductDto`.
     *
     * @return MoySkladDtoCollection<ProductDto>
     */
    public function createProductsBatch(MoySkladDtoCollection $products, ?string $expand = null): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Product->endpoint().'/batch',
            $products,
            $this->query(['expand' => $expand]),
        ));

        return MoySkladDtoCollection::fromBatchRows(ProductDto::class, $response->array());
    }

    /**
     * Обновляет товар по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/product/{id}`.
     * 2. Сериализует `ProductDto` в JSON payload.
     * 3. Выполняет `PUT entity/product/{id}`.
     * 4. Возвращает обновленный товар как `ProductDto`.
     *
     * @return ProductDto
     */
    public function updateProduct(string $id, ProductDto $product, ?string $expand = null): ProductDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Product->endpoint()."/{$id}",
            $product,
            $this->query(['expand' => $expand]),
        ));

        return ProductDto::fromArray($response->array());
    }

    /**
     * Удаляет товар по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/product/{id}`.
     * 2. Выполняет `DELETE entity/product/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProduct(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Product->endpoint()."/{$id}"));
    }

    /**
     * Удаляет товары пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых товаров.
     * 2. Выполняет `POST entity/product/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProductsBatch(MoySkladDtoCollection $products): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Product->endpoint().'/delete',
            $products,
        ));

        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $response->array());
    }

    /**
     * Получает metadata товаров.
     *
     * Шаги:
     * 1. Собирает query-параметр `expand`, если он задан.
     * 2. Выполняет `GET entity/product/metadata`.
     * 3. Возвращает metadata как `MetadataDto`.
     *
     * @return MetadataDto
     */
    public function getMetadata(?string $expand = null): MetadataDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Product->endpoint().'/metadata',
            $this->query(['expand' => $expand]),
        ));

        return MetadataDto::fromArray($response->array());
    }

    /**
     * Получает изображения товара.
     *
     * Шаги:
     * 1. Подставляет `$productId` в `entity/product/{id}/images`.
     * 2. Передает параметры пагинации и `fields`.
     * 3. Возвращает список изображений как `ImageListDto`.
     *
     * @return ImageListDto
     */
    public function getProductImages(
        string $productId,
        int $limit = 1000,
        int $offset = 0,
        ?string $fields = null,
    ): ImageListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Product->endpoint()."/{$productId}/images",
            $this->query(['limit' => $limit, 'offset' => $offset, 'fields' => $fields]),
        ));

        return ImageListDto::fromArray($response->array());
    }

    /**
     * Добавляет одно изображение к товару.
     *
     * Шаги:
     * 1. Принимает `FileUploadDto` с `filename` и base64 `content`.
     * 2. Выполняет `POST entity/product/{id}/images`.
     * 3. Возвращает все изображения товара как коллекцию `ImageDto`.
     *
     * @return MoySkladDtoCollection<ImageDto>
     */
    public function addProductImage(string $productId, FileUploadDto $image): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Product->endpoint()."/{$productId}/images",
            $image,
        ));

        return MoySkladDtoCollection::fromBatchRows(ImageDto::class, $response->array());
    }

    /**
     * Добавляет несколько изображений к товару.
     *
     * Шаги:
     * 1. Принимает коллекцию `FileUploadDto`.
     * 2. Выполняет `POST entity/product/{id}/images`.
     * 3. Возвращает все изображения товара как коллекцию `ImageDto`.
     *
     * @return MoySkladDtoCollection<ImageDto>
     */
    public function addProductImages(string $productId, MoySkladDtoCollection $images): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Product->endpoint()."/{$productId}/images",
            $images,
        ));

        return MoySkladDtoCollection::fromBatchRows(ImageDto::class, $response->array());
    }

    /**
     * Удаляет изображение товара.
     *
     * Шаги:
     * 1. Подставляет `$productId` и `$imageId` в URI изображения.
     * 2. Выполняет `DELETE entity/product/{id}/images/{imageId}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProductImage(string $productId, string $imageId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Product->endpoint()."/{$productId}/images/{$imageId}",
        ));
    }

    /**
     * Удаляет изображения товара пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых изображений.
     * 2. Выполняет `POST entity/product/{id}/images/delete`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProductImages(string $productId, MoySkladDtoCollection $images): void
    {
        $this->client->send(MoySkladRequest::post(
            EntityType::Product->endpoint()."/{$productId}/images/delete",
            $images,
        ));
    }

    /**
     * Получает файлы товара.
     *
     * Шаги:
     * 1. Подставляет `$productId` в `entity/product/{id}/files`.
     * 2. Передает параметры пагинации.
     * 3. Возвращает список файлов как `FileListDto`.
     *
     * @return FileListDto
     */
    public function getProductFiles(string $productId, int $limit = 1000, int $offset = 0): FileListDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Product->endpoint()."/{$productId}/files",
            $this->query(['limit' => $limit, 'offset' => $offset]),
        ));

        return FileListDto::fromArray($response->array());
    }

    /**
     * Добавляет файлы к товару.
     *
     * Шаги:
     * 1. Принимает коллекцию `FileUploadDto`.
     * 2. Выполняет `POST entity/product/{id}/files`.
     * 3. Возвращает все файлы товара как коллекцию `FileDto`.
     *
     * @return MoySkladDtoCollection<FileDto>
     */
    public function addProductFiles(string $productId, MoySkladDtoCollection $files): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Product->endpoint()."/{$productId}/files",
            $files,
        ));

        return MoySkladDtoCollection::fromBatchRows(FileDto::class, $response->array());
    }

    /**
     * Удаляет файл товара.
     *
     * Шаги:
     * 1. Подставляет `$productId` и `$fileId` в URI файла.
     * 2. Выполняет `DELETE entity/product/{id}/files/{fileId}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProductFile(string $productId, string $fileId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Product->endpoint()."/{$productId}/files/{$fileId}",
        ));
    }

    /**
     * Получает неснижаемые остатки товара по складам.
     *
     * Шаги:
     * 1. Подставляет `$productId` в `entity/product/{id}/storebalances`.
     * 2. Передает параметры пагинации.
     * 3. Возвращает список НСО как `StoreBalanceListDto`.
     *
     * @return StoreBalanceListDto
     */
    public function getProductStoreBalances(
        string $productId,
        int $limit = 1000,
        int $offset = 0,
    ): StoreBalanceListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Product->endpoint()."/{$productId}/storebalances",
            $this->query(['limit' => $limit, 'offset' => $offset]),
        ));

        return StoreBalanceListDto::fromArray($response->array());
    }

    /**
     * Создает неснижаемый остаток товара для склада.
     *
     * Шаги:
     * 1. Принимает `StoreBalanceDto` со складом и количеством.
     * 2. Выполняет `POST entity/product/{id}/storebalances`.
     * 3. Возвращает созданный НСО как `StoreBalanceDto`.
     *
     * @return StoreBalanceDto
     */
    public function createProductStoreBalance(string $productId, StoreBalanceDto $storeBalance): StoreBalanceDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Product->endpoint()."/{$productId}/storebalances",
            $storeBalance,
        ));

        return StoreBalanceDto::fromArray($response->array());
    }

    /**
     * Получает неснижаемый остаток товара по ID строки.
     *
     * Шаги:
     * 1. Подставляет `$productId` и `$storeBalanceId` в URI НСО.
     * 2. Выполняет `GET entity/product/{id}/storebalances/{storeBalanceId}`.
     * 3. Возвращает НСО как `StoreBalanceDto`.
     *
     * @return StoreBalanceDto
     */
    public function getProductStoreBalanceById(string $productId, string $storeBalanceId): StoreBalanceDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Product->endpoint()."/{$productId}/storebalances/{$storeBalanceId}",
        ));

        return StoreBalanceDto::fromArray($response->array());
    }

    /**
     * Обновляет неснижаемый остаток товара.
     *
     * Шаги:
     * 1. Подставляет `$productId` и `$storeBalanceId` в URI НСО.
     * 2. Сериализует `StoreBalanceDto` в JSON payload.
     * 3. Выполняет `PUT entity/product/{id}/storebalances/{storeBalanceId}`.
     * 4. Возвращает обновленный НСО как `StoreBalanceDto`.
     *
     * @return StoreBalanceDto
     */
    public function updateProductStoreBalance(
        string $productId,
        string $storeBalanceId,
        StoreBalanceDto $storeBalance,
    ): StoreBalanceDto {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Product->endpoint()."/{$productId}/storebalances/{$storeBalanceId}",
            $storeBalance,
        ));

        return StoreBalanceDto::fromArray($response->array());
    }

    /**
     * Удаляет неснижаемый остаток товара.
     *
     * Шаги:
     * 1. Подставляет `$productId` и `$storeBalanceId` в URI НСО.
     * 2. Выполняет `DELETE entity/product/{id}/storebalances/{storeBalanceId}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProductStoreBalance(string $productId, string $storeBalanceId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Product->endpoint()."/{$productId}/storebalances/{$storeBalanceId}",
        ));
    }

    /**
     * Удаляет неснижаемые остатки товара пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых НСО.
     * 2. Выполняет `POST entity/product/{id}/storebalances/delete`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProductStoreBalances(string $productId, MoySkladDtoCollection $storeBalances): void
    {
        $this->client->send(MoySkladRequest::post(
            EntityType::Product->endpoint()."/{$productId}/storebalances/delete",
            $storeBalances,
        ));
    }

    /**
     * @param  array<string, mixed>  $query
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
