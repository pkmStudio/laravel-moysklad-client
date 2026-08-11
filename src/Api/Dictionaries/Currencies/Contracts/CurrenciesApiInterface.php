<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\DTOs\CurrencyDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Currencies\DTOs\CurrencyListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/currencies`.
 */
interface CurrenciesApiInterface extends MoySkladApiInterface
{
    /**
     * См. CurrenciesApi::getCurrencies().
     */
    public function getCurrencies(int $limit = 1000, int $offset = 0, ?string $search = null, \Stringable|string|null $filter = null, ?string $expand = null, ?string $order = null): CurrencyListDto;

    /**
     * См. CurrenciesApi::getCurrencyById().
     */
    public function getCurrencyById(string $id, ?string $expand = null): CurrencyDto;

    /**
     * См. CurrenciesApi::createCurrency().
     */
    public function createCurrency(CurrencyDto $currency, ?string $expand = null): CurrencyDto;

    /**
     * См. CurrenciesApi::createCurrenciesBatch().
     */
    public function createCurrenciesBatch(MoySkladDtoCollection $currencies, ?string $expand = null): MoySkladDtoCollection;

    /**
     * См. CurrenciesApi::updateCurrency().
     */
    public function updateCurrency(string $id, CurrencyDto $currency, ?string $expand = null): CurrencyDto;

    /**
     * См. CurrenciesApi::deleteCurrency().
     */
    public function deleteCurrency(string $id): void;

    /**
     * См. CurrenciesApi::deleteCurrenciesBatch().
     */
    public function deleteCurrenciesBatch(MoySkladDtoCollection $currencies): MoySkladDtoCollection;
}
