<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Products\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\ImageListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\ProductListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\StoreBalanceDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Products\DTOs\StoreBalanceListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/products`.
 */
interface ProductsApiInterface extends MoySkladApiInterface
{
    /**
     * См. ProductsApi::getProducts().
     */
    public function getProducts(int $limit = 1000, int $offset = 0, ?string $search = null, \Stringable|string|null $filter = null, ?string $expand = null, ?string $order = null, ?string $fields = null): ProductListDto;

    /**
     * См. ProductsApi::getProductById().
     */
    public function getProductById(string $id, ?string $expand = null, ?string $fields = null): ProductDto;

    /**
     * См. ProductsApi::createProduct().
     */
    public function createProduct(ProductDto $product, ?string $expand = null): ProductDto;

    /**
     * См. ProductsApi::createProductsBatch().
     */
    public function createProductsBatch(MoySkladDtoCollection $products, ?string $expand = null): MoySkladDtoCollection;

    /**
     * См. ProductsApi::updateProduct().
     */
    public function updateProduct(string $id, ProductDto $product, ?string $expand = null): ProductDto;

    /**
     * См. ProductsApi::deleteProduct().
     */
    public function deleteProduct(string $id): void;

    /**
     * См. ProductsApi::deleteProductsBatch().
     */
    public function deleteProductsBatch(MoySkladDtoCollection $products): MoySkladDtoCollection;

    /**
     * См. ProductsApi::getMetadata().
     */
    public function getMetadata(?string $expand = null): MetadataDto;

    /**
     * См. ProductsApi::getProductImages().
     */
    public function getProductImages(string $productId, int $limit = 1000, int $offset = 0, ?string $fields = null): ImageListDto;

    /**
     * См. ProductsApi::addProductImage().
     */
    public function addProductImage(string $productId, FileUploadDto $image): MoySkladDtoCollection;

    /**
     * См. ProductsApi::addProductImages().
     */
    public function addProductImages(string $productId, MoySkladDtoCollection $images): MoySkladDtoCollection;

    /**
     * См. ProductsApi::deleteProductImage().
     */
    public function deleteProductImage(string $productId, string $imageId): void;

    /**
     * См. ProductsApi::deleteProductImages().
     */
    public function deleteProductImages(string $productId, MoySkladDtoCollection $images): void;

    /**
     * См. ProductsApi::getProductFiles().
     */
    public function getProductFiles(string $productId, int $limit = 1000, int $offset = 0): FileListDto;

    /**
     * См. ProductsApi::addProductFiles().
     */
    public function addProductFiles(string $productId, MoySkladDtoCollection $files): MoySkladDtoCollection;

    /**
     * См. ProductsApi::deleteProductFile().
     */
    public function deleteProductFile(string $productId, string $fileId): void;

    /**
     * См. ProductsApi::getProductStoreBalances().
     */
    public function getProductStoreBalances(string $productId, int $limit = 1000, int $offset = 0): StoreBalanceListDto;

    /**
     * См. ProductsApi::createProductStoreBalance().
     */
    public function createProductStoreBalance(string $productId, StoreBalanceDto $storeBalance): StoreBalanceDto;

    /**
     * См. ProductsApi::getProductStoreBalanceById().
     */
    public function getProductStoreBalanceById(string $productId, string $storeBalanceId): StoreBalanceDto;

    /**
     * См. ProductsApi::updateProductStoreBalance().
     */
    public function updateProductStoreBalance(string $productId, string $storeBalanceId, StoreBalanceDto $storeBalance): StoreBalanceDto;

    /**
     * См. ProductsApi::deleteProductStoreBalance().
     */
    public function deleteProductStoreBalance(string $productId, string $storeBalanceId): void;

    /**
     * См. ProductsApi::deleteProductStoreBalances().
     */
    public function deleteProductStoreBalances(string $productId, MoySkladDtoCollection $storeBalances): void;
}
