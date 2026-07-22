<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api;

use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\DTOs\ProductDto;
use PkmStudio\MoySkladClient\DTOs\ProductListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ProductsApi
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    public function getProducts(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        ?string $filter = null,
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

    public function createProduct(ProductDto $product, ?string $expand = null): ProductDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Product->endpoint(),
            $product,
            $this->query(['expand' => $expand]),
        ));

        return ProductDto::fromArray($response->array());
    }

    public function createProductsBatch(MoySkladDtoCollection $products, ?string $expand = null): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Product->endpoint().'/batch',
            $products,
            $this->query(['expand' => $expand]),
        ));

        return MoySkladDtoCollection::fromRows(ProductDto::class, $response->array());
    }

    public function updateProduct(string $id, ProductDto $product, ?string $expand = null): ProductDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Product->endpoint()."/{$id}",
            $product,
            $this->query(['expand' => $expand]),
        ));

        return ProductDto::fromArray($response->array());
    }

    public function deleteProduct(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Product->endpoint()."/{$id}"));
    }

    public function deleteProductsBatch(MoySkladDtoCollection $products): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Product->endpoint().'/delete',
            $products,
        ));

        return MoySkladDtoCollection::fromRows(ProductDto::class, $response->array());
    }

    public function getMetadata(?string $expand = null): MetadataDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Product->endpoint().'/metadata',
            $this->query(['expand' => $expand]),
        ));

        return MetadataDto::fromArray($response->array());
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    private function query(array $query): array
    {
        return array_filter($query, static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}
