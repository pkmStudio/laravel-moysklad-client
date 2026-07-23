<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\Countries\CountriesApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Countries\DTOs\CountryDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Countries\DTOs\CountryListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Countries\Filters\CountryFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new CountriesApi($this->client);
});

it('gets countries using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/country', [
        'rows' => [['id' => 'country-1', 'name' => 'Россия']],
    ]);

    $result = $this->api->getCountries(
        filter: CountryFilter::make()->name('Россия')->shared(true),
    );

    expect($result)->toBeInstanceOf(CountryListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(CountryDto::class);
    expect($result->rows->all()[0]->name)->toBe('Россия');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/country',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=Россия;shared=true'],
    ]);
});

it('hydrates the country dto shape without losing unknown fields', function () {
    $country = CountryDto::fromArray([
        'name' => 'Россия',
        'code' => 'RU',
        'externalCode' => 'ru',
        'shared' => true,
        'unknownField' => 'kept',
    ]);

    expect($country->externalCode)->toBe('ru');
    expect($country->shared)->toBeTrue();
    expect($country->toArray()['unknownField'])->toBe('kept');
});

it('supports country crud routes', function () {
    $this->client->willRespond('GET', 'entity/country/country-1', ['id' => 'country-1', 'name' => 'Россия']);
    $this->client->willRespond('POST', 'entity/country', ['id' => 'country-1', 'name' => 'Россия']);
    $this->client->willRespond('PUT', 'entity/country/country-1', ['id' => 'country-1', 'shared' => true]);

    $found = $this->api->getCountryById('country-1');
    $created = $this->api->createCountry(new CountryDto(name: 'Россия', code: 'RU'));
    $updated = $this->api->updateCountry('country-1', new CountryDto(shared: true));
    $this->api->deleteCountry('country-1');

    expect($found)->toBeInstanceOf(CountryDto::class);
    expect($created->name)->toBe('Россия');
    expect($updated->shared)->toBeTrue();
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/country/country-1', 'payload' => []],
        ['method' => 'POST', 'uri' => 'entity/country', 'payload' => ['name' => 'Россия', 'code' => 'RU']],
        ['method' => 'PUT', 'uri' => 'entity/country/country-1', 'payload' => ['shared' => true]],
        ['method' => 'DELETE', 'uri' => 'entity/country/country-1', 'payload' => []],
    ]);
});

it('supports country batch routes', function () {
    $this->client->willRespond('POST', 'entity/country/batch', [
        ['id' => 'country-1', 'name' => 'Россия'],
    ]);
    $this->client->willRespond('POST', 'entity/country/delete', [
        ['meta' => ['href' => 'https://example.test/country-1', 'type' => 'country']],
    ]);

    $created = $this->api->createCountriesBatch(new MoySkladDtoCollection([
        new CountryDto(name: 'Россия', code: 'RU'),
    ]));
    $deleted = $this->api->deleteCountriesBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/country-1', type: 'country')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(CountryDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('exposes countries api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->countriesApi())->toBeInstanceOf(CountriesApi::class);
});
