<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\DTOs\SalesChannelDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\SalesChannels\DTOs\SalesChannelListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/saleschannels`.
 */
interface SalesChannelsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список каналов продаж.
     */
    public function getSalesChannels(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): SalesChannelListDto;

    /**
     * Создает канал продаж.
     */
    public function createSalesChannel(SalesChannelDto $salesChannel, ?string $expand = null): SalesChannelDto;

    /**
     * Создает каналы продаж пачкой.
     *
     * @param MoySkladDtoCollection<SalesChannelDto> $salesChannels
     * @return MoySkladDtoCollection<SalesChannelDto>
     */
    public function createSalesChannelsBatch(
        MoySkladDtoCollection $salesChannels,
        ?string $expand = null,
    ): MoySkladDtoCollection;

    /**
     * Получает канал продаж по ID.
     */
    public function getSalesChannelById(string $id, ?string $expand = null): SalesChannelDto;

    /**
     * Обновляет канал продаж по ID.
     */
    public function updateSalesChannel(
        string $id,
        SalesChannelDto $salesChannel,
        ?string $expand = null,
    ): SalesChannelDto;

    /**
     * Удаляет канал продаж по ID.
     */
    public function deleteSalesChannel(string $id): void;

    /**
     * Удаляет каналы продаж пачкой по meta-ссылкам.
     *
     * @param MoySkladDtoCollection<SalesChannelDto> $salesChannels
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteSalesChannelsBatch(MoySkladDtoCollection $salesChannels): MoySkladDtoCollection;
}
