<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Variants\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantCharacteristicDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantCharacteristicListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Variants\DTOs\VariantMetadataDto;

/**
 * Контракт SDK-style API для группы `dictionaries/variants`.
 */
interface VariantsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список модификаций.
     */
    public function getVariants(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $fields = null,
        ?string $order = null,
    ): VariantListDto;

    /**
     * Получает модификацию по ID.
     */
    public function getVariantById(string $id, ?string $expand = null, ?string $fields = null): VariantDto;

    /**
     * Создает модификацию.
     */
    public function createVariant(VariantDto $variant, ?string $expand = null): VariantDto;

    /**
     * Создает или обновляет модификации пачкой.
     *
     * @return MoySkladDtoCollection<VariantDto>
     */
    public function createVariantsBatch(MoySkladDtoCollection $variants, ?string $expand = null): MoySkladDtoCollection;

    /**
     * Обновляет модификацию по ID.
     */
    public function updateVariant(string $id, VariantDto $variant, ?string $expand = null): VariantDto;

    /**
     * Удаляет модификацию по ID.
     */
    public function deleteVariant(string $id): void;

    /**
     * Удаляет модификации пачкой по meta-ссылкам.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteVariantsBatch(MoySkladDtoCollection $variants): MoySkladDtoCollection;

    /**
     * Получает metadata модификаций.
     */
    public function getVariantMetadata(): VariantMetadataDto;

    /**
     * Получает список характеристик модификаций.
     */
    public function getVariantCharacteristics(): VariantCharacteristicListDto;

    /**
     * Получает характеристику модификаций по ID.
     */
    public function getVariantCharacteristicById(string $id): VariantCharacteristicDto;

    /**
     * Создает характеристику модификаций.
     */
    public function createVariantCharacteristic(VariantCharacteristicDto $characteristic): VariantCharacteristicDto;
}
