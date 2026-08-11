<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Bundles;

use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\Contracts\BundlesApiInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs\BundleComponentDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs\BundleComponentListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs\BundleDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Bundles\DTOs\BundleListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class BundlesApi implements BundlesApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список комплектов.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/bundle` через Laravel transport.
     * 3. Возвращает ответ как `BundleListDto` с коллекцией `BundleDto` в `rows`.
     *
     * @return BundleListDto
     */
    public function getBundles(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): BundleListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Bundle->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
            ]),
        ));

        return BundleListDto::fromArray($response->array());
    }

    /**
     * Получает комплект по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/bundle/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `BundleDto`.
     *
     * @return BundleDto
     */
    public function getBundleById(string $id, ?string $expand = null): BundleDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Bundle->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ));

        return BundleDto::fromArray($response->array());
    }

    /**
     * Создает комплект.
     *
     * Шаги:
     * 1. Принимает `BundleDto` с полями комплекта.
     * 2. Сериализует DTO в JSON payload.
     * 3. Выполняет `POST entity/bundle`.
     * 4. Возвращает созданный комплект как `BundleDto`.
     *
     * @return BundleDto
     */
    public function createBundle(BundleDto $bundle, ?string $expand = null): BundleDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Bundle->endpoint(),
            $bundle,
            $this->query(['expand' => $expand]),
        ));

        return BundleDto::fromArray($response->array());
    }

    /**
     * Создает или обновляет комплекты пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `BundleDto`.
     * 2. Сериализует коллекцию в JSON-массив до 1000 элементов.
     * 3. Выполняет `POST entity/bundle/batch`.
     * 4. Возвращает результат как коллекцию `BundleDto`.
     *
     * @return MoySkladDtoCollection<BundleDto>
     */
    public function createBundlesBatch(MoySkladDtoCollection $bundles, ?string $expand = null): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Bundle->endpoint().'/batch',
            $bundles,
            $this->query(['expand' => $expand]),
        ));

        return MoySkladDtoCollection::fromBatchRows(BundleDto::class, $response->array());
    }

    /**
     * Обновляет комплект по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/bundle/{id}`.
     * 2. Сериализует `BundleDto` в JSON payload.
     * 3. Выполняет `PUT entity/bundle/{id}`.
     * 4. Возвращает обновленный комплект как `BundleDto`.
     *
     * @return BundleDto
     */
    public function updateBundle(string $id, BundleDto $bundle, ?string $expand = null): BundleDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Bundle->endpoint()."/{$id}",
            $bundle,
            $this->query(['expand' => $expand]),
        ));

        return BundleDto::fromArray($response->array());
    }

    /**
     * Удаляет комплект по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/bundle/{id}`.
     * 2. Выполняет `DELETE entity/bundle/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteBundle(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Bundle->endpoint()."/{$id}"));
    }

    /**
     * Удаляет комплекты пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых комплектов.
     * 2. Выполняет `POST entity/bundle/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteBundlesBatch(MoySkladDtoCollection $bundles): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Bundle->endpoint().'/delete',
            $bundles,
        ));

        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $response->array());
    }

    /**
     * Получает компоненты комплекта.
     *
     * Шаги:
     * 1. Подставляет `$bundleId` в `entity/bundle/{id}/components`.
     * 2. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Возвращает компоненты как `BundleComponentListDto`.
     *
     * @return BundleComponentListDto
     */
    public function getBundleComponents(
        string $bundleId,
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): BundleComponentListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Bundle->endpoint()."/{$bundleId}/components",
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
            ]),
        ));

        return BundleComponentListDto::fromArray($response->array());
    }

    /**
     * Добавляет один компонент комплекта.
     *
     * Шаги:
     * 1. Принимает `BundleComponentDto`.
     * 2. Выполняет `POST entity/bundle/{id}/components`.
     * 3. Возвращает все добавленные компоненты как коллекцию `BundleComponentDto`.
     *
     * @return MoySkladDtoCollection<BundleComponentDto>
     */
    public function createBundleComponent(
        string $bundleId,
        BundleComponentDto $component,
        ?string $expand = null,
    ): MoySkladDtoCollection {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Bundle->endpoint()."/{$bundleId}/components",
            $component,
            $this->query(['expand' => $expand]),
        ));

        return MoySkladDtoCollection::fromBatchRows(BundleComponentDto::class, $response->array());
    }

    /**
     * Добавляет несколько компонентов комплекта.
     *
     * Шаги:
     * 1. Принимает коллекцию `BundleComponentDto`.
     * 2. Выполняет `POST entity/bundle/{id}/components`.
     * 3. Возвращает все добавленные компоненты как коллекцию `BundleComponentDto`.
     *
     * @return MoySkladDtoCollection<BundleComponentDto>
     */
    public function createBundleComponents(
        string $bundleId,
        MoySkladDtoCollection $components,
        ?string $expand = null,
    ): MoySkladDtoCollection {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Bundle->endpoint()."/{$bundleId}/components",
            $components,
            $this->query(['expand' => $expand]),
        ));

        return MoySkladDtoCollection::fromBatchRows(BundleComponentDto::class, $response->array());
    }

    /**
     * Получает компонент комплекта по ID.
     *
     * Шаги:
     * 1. Подставляет `$bundleId` и `$componentId` в URI компонента.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает компонент как `BundleComponentDto`.
     *
     * @return BundleComponentDto
     */
    public function getBundleComponentById(
        string $bundleId,
        string $componentId,
        ?string $expand = null,
    ): BundleComponentDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Bundle->endpoint()."/{$bundleId}/components/{$componentId}",
            $this->query(['expand' => $expand]),
        ));

        return BundleComponentDto::fromArray($response->array());
    }

    /**
     * Обновляет компонент комплекта.
     *
     * Шаги:
     * 1. Подставляет `$bundleId` и `$componentId` в URI компонента.
     * 2. Сериализует `BundleComponentDto` в JSON payload.
     * 3. Выполняет `PUT entity/bundle/{id}/components/{componentId}`.
     * 4. Возвращает обновленный компонент как `BundleComponentDto`.
     *
     * @return BundleComponentDto
     */
    public function updateBundleComponent(
        string $bundleId,
        string $componentId,
        BundleComponentDto $component,
        ?string $expand = null,
    ): BundleComponentDto {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Bundle->endpoint()."/{$bundleId}/components/{$componentId}",
            $component,
            $this->query(['expand' => $expand]),
        ));

        return BundleComponentDto::fromArray($response->array());
    }

    /**
     * Удаляет компонент комплекта.
     *
     * Шаги:
     * 1. Подставляет `$bundleId` и `$componentId` в URI компонента.
     * 2. Выполняет `DELETE entity/bundle/{id}/components/{componentId}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteBundleComponent(string $bundleId, string $componentId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Bundle->endpoint()."/{$bundleId}/components/{$componentId}",
        ));
    }

    /**
     * Удаляет компоненты комплекта пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых компонентов.
     * 2. Выполняет `POST entity/bundle/{id}/components/delete`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteBundleComponentsBatch(string $bundleId, MoySkladDtoCollection $components): void
    {
        $this->client->send(MoySkladRequest::post(
            EntityType::Bundle->endpoint()."/{$bundleId}/components/delete",
            $components,
        ));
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
