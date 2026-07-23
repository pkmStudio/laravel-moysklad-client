<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\DTOs\TaxRateDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\DTOs\TaxRateListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/taxrates`.
 */
interface TaxRatesApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список ставок НДС.
     */
    public function getTaxRates(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): TaxRateListDto;

    /**
     * Создает ставку НДС.
     */
    public function createTaxRate(TaxRateDto $taxRate, ?string $expand = null): TaxRateDto;

    /**
     * Создает ставки НДС пачкой.
     *
     * @param MoySkladDtoCollection<TaxRateDto> $taxRates
     * @return MoySkladDtoCollection<TaxRateDto>
     */
    public function createTaxRatesBatch(MoySkladDtoCollection $taxRates, ?string $expand = null): MoySkladDtoCollection;

    /**
     * Получает ставку НДС по ID.
     */
    public function getTaxRateById(string $id, ?string $expand = null): TaxRateDto;

    /**
     * Обновляет ставку НДС по ID.
     */
    public function updateTaxRate(string $id, TaxRateDto $taxRate, ?string $expand = null): TaxRateDto;

    /**
     * Удаляет ставку НДС по ID.
     */
    public function deleteTaxRate(string $id): void;

    /**
     * Удаляет ставки НДС пачкой по meta-ссылкам.
     *
     * @param MoySkladDtoCollection<TaxRateDto> $taxRates
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteTaxRatesBatch(MoySkladDtoCollection $taxRates): MoySkladDtoCollection;
}
