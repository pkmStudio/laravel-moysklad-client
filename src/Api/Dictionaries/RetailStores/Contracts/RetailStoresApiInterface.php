<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\DTOs\RetailStoreDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\DTOs\RetailStoreListDto;

/**
 * Контракт SDK-style API для группы `dictionaries/retailstores`.
 */
interface RetailStoresApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список точек продаж.
     */
    public function getRetailStores(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): RetailStoreListDto;

    /**
     * Получает точку продаж по ID.
     */
    public function getRetailStoreById(string $id, ?string $expand = null): RetailStoreDto;

    /**
     * Создает точку продаж.
     */
    public function createRetailStore(RetailStoreDto $retailStore, ?string $expand = null): RetailStoreDto;

    /**
     * Создает или обновляет точки продаж пачкой.
     *
     * @param MoySkladDtoCollection<RetailStoreDto> $retailStores
     * @return MoySkladDtoCollection<RetailStoreDto>
     */
    public function createRetailStoresBatch(MoySkladDtoCollection $retailStores, ?string $expand = null): MoySkladDtoCollection;

    /**
     * Обновляет точку продаж по ID.
     */
    public function updateRetailStore(string $id, RetailStoreDto $retailStore, ?string $expand = null): RetailStoreDto;

    /**
     * Удаляет точку продаж по ID.
     */
    public function deleteRetailStore(string $id): void;

    /**
     * Удаляет точки продаж пачкой по meta-ссылкам.
     *
     * @param MoySkladDtoCollection<RetailStoreDto> $retailStores
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteRetailStoresBatch(MoySkladDtoCollection $retailStores): MoySkladDtoCollection;

    /**
     * Получает мастер-точки продаж для указанной точки.
     */
    public function getMasterRetailStores(
        string $retailStoreId,
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): RetailStoreListDto;

    /**
     * Добавляет мастер-точку продаж.
     */
    public function addMasterRetailStore(
        string $retailStoreId,
        RetailStoreDto $retailStore,
        ?string $expand = null,
    ): RetailStoreDto;
}
