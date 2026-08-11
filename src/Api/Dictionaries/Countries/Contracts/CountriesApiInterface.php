<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Countries\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Countries\DTOs\CountryDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Countries\DTOs\CountryListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/countries`.
 */
interface CountriesApiInterface extends MoySkladApiInterface
{
    /**
     * См. CountriesApi::getCountries().
     */
    public function getCountries(int $limit = 1000, int $offset = 0, ?string $search = null, \Stringable|string|null $filter = null, ?string $expand = null, ?string $order = null): CountryListDto;

    /**
     * См. CountriesApi::getCountryById().
     */
    public function getCountryById(string $id, ?string $expand = null): CountryDto;

    /**
     * См. CountriesApi::createCountry().
     */
    public function createCountry(CountryDto $country, ?string $expand = null): CountryDto;

    /**
     * См. CountriesApi::createCountriesBatch().
     */
    public function createCountriesBatch(MoySkladDtoCollection $countries, ?string $expand = null): MoySkladDtoCollection;

    /**
     * См. CountriesApi::updateCountry().
     */
    public function updateCountry(string $id, CountryDto $country, ?string $expand = null): CountryDto;

    /**
     * См. CountriesApi::deleteCountry().
     */
    public function deleteCountry(string $id): void;

    /**
     * См. CountriesApi::deleteCountriesBatch().
     */
    public function deleteCountriesBatch(MoySkladDtoCollection $countries): MoySkladDtoCollection;
}
