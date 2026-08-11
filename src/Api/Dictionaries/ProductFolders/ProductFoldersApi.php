<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders;

use PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders\Contracts\ProductFoldersApiInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders\DTOs\ProductFolderDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders\DTOs\ProductFolderListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ProductFoldersApi implements ProductFoldersApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список групп товаров.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/productfolder` через Laravel transport.
     * 3. Возвращает ответ как `ProductFolderListDto` с коллекцией `ProductFolderDto` в `rows`.
     *
     * @return ProductFolderListDto
     */
    public function getProductFolders(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ProductFolderListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::ProductFolder->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
            ]),
        ));

        return ProductFolderListDto::fromArray($response->array());
    }

    /**
     * Получает группу товаров по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/productfolder/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `ProductFolderDto`.
     *
     * @return ProductFolderDto
     */
    public function getProductFolderById(string $id, ?string $expand = null): ProductFolderDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::ProductFolder->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ));

        return ProductFolderDto::fromArray($response->array());
    }

    /**
     * Создает группу товаров.
     *
     * Шаги:
     * 1. Принимает `ProductFolderDto` с полями группы товаров.
     * 2. Сериализует DTO в JSON payload.
     * 3. Выполняет `POST entity/productfolder`.
     * 4. Возвращает созданную группу как `ProductFolderDto`.
     *
     * @return ProductFolderDto
     */
    public function createProductFolder(ProductFolderDto $productFolder, ?string $expand = null): ProductFolderDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::ProductFolder->endpoint(),
            $productFolder,
            $this->query(['expand' => $expand]),
        ));

        return ProductFolderDto::fromArray($response->array());
    }

    /**
     * Создает или обновляет группы товаров пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `ProductFolderDto`.
     * 2. Сериализует коллекцию в JSON-массив до 1000 элементов.
     * 3. Выполняет `POST entity/productfolder/batch`.
     * 4. Возвращает результат как коллекцию `ProductFolderDto`.
     *
     * @return MoySkladDtoCollection<ProductFolderDto>
     */
    public function createProductFoldersBatch(
        MoySkladDtoCollection $productFolders,
        ?string $expand = null,
    ): MoySkladDtoCollection {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::ProductFolder->endpoint().'/batch',
            $productFolders,
            $this->query(['expand' => $expand]),
        ));

        return MoySkladDtoCollection::fromBatchRows(ProductFolderDto::class, $response->array());
    }

    /**
     * Обновляет группу товаров по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/productfolder/{id}`.
     * 2. Сериализует `ProductFolderDto` в JSON payload.
     * 3. Выполняет `PUT entity/productfolder/{id}`.
     * 4. Возвращает обновленную группу как `ProductFolderDto`.
     *
     * @return ProductFolderDto
     */
    public function updateProductFolder(
        string $id,
        ProductFolderDto $productFolder,
        ?string $expand = null,
    ): ProductFolderDto {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::ProductFolder->endpoint()."/{$id}",
            $productFolder,
            $this->query(['expand' => $expand]),
        ));

        return ProductFolderDto::fromArray($response->array());
    }

    /**
     * Удаляет группу товаров по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/productfolder/{id}`.
     * 2. Выполняет `DELETE entity/productfolder/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProductFolder(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::ProductFolder->endpoint()."/{$id}"));
    }

    /**
     * Удаляет группы товаров пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых групп товаров.
     * 2. Выполняет `POST entity/productfolder/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProductFoldersBatch(MoySkladDtoCollection $productFolders): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::ProductFolder->endpoint().'/delete',
            $productFolders,
        ));

        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $response->array());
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
