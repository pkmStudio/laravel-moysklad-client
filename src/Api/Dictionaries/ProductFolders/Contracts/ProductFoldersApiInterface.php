<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders\DTOs\ProductFolderDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProductFolders\DTOs\ProductFolderListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/productFolders`.
 */
interface ProductFoldersApiInterface extends MoySkladApiInterface
{
    /**
     * См. ProductFoldersApi::getProductFolders().
     */
    public function getProductFolders(int $limit = 1000, int $offset = 0, ?string $search = null, \Stringable|string|null $filter = null, ?string $expand = null, ?string $order = null): ProductFolderListDto;

    /**
     * См. ProductFoldersApi::getProductFolderById().
     */
    public function getProductFolderById(string $id, ?string $expand = null): ProductFolderDto;

    /**
     * См. ProductFoldersApi::createProductFolder().
     */
    public function createProductFolder(ProductFolderDto $productFolder, ?string $expand = null): ProductFolderDto;

    /**
     * См. ProductFoldersApi::createProductFoldersBatch().
     */
    public function createProductFoldersBatch(MoySkladDtoCollection $productFolders, ?string $expand = null): MoySkladDtoCollection;

    /**
     * См. ProductFoldersApi::updateProductFolder().
     */
    public function updateProductFolder(string $id, ProductFolderDto $productFolder, ?string $expand = null): ProductFolderDto;

    /**
     * См. ProductFoldersApi::deleteProductFolder().
     */
    public function deleteProductFolder(string $id): void;

    /**
     * См. ProductFoldersApi::deleteProductFoldersBatch().
     */
    public function deleteProductFoldersBatch(MoySkladDtoCollection $productFolders): MoySkladDtoCollection;
}
