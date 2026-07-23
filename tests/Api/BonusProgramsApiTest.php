<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\BonusProgramsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\Contracts\BonusProgramsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\DTOs\BonusProgramDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\DTOs\BonusProgramListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\Filters\BonusProgramFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new BonusProgramsApi($this->client);
});

it('gets bonus programs using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/bonusprogram', [
        'rows' => [[
            'id' => 'bonus-1',
            'name' => 'Клуб',
            'active' => true,
            'earnRateRoublesToPoint' => 7,
        ]],
    ]);

    $result = $this->api->getBonusPrograms(
        search: 'Клуб',
        filter: BonusProgramFilter::make()->name('Клуб')->active(true),
        order: 'name,asc',
    );

    expect($result)->toBeInstanceOf(BonusProgramListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(BonusProgramDto::class);
    expect($result->rows->all()[0]->earnRateRoublesToPoint)->toBe(7);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/bonusprogram',
        'payload' => [
            'limit' => 1000,
            'offset' => 0,
            'search' => 'Клуб',
            'filter' => 'name=Клуб;active=true',
            'order' => 'name,asc',
        ],
    ]);
});

it('hydrates the bonus program dto shape without losing unknown fields', function () {
    $bonusProgram = BonusProgramDto::fromArray([
        'meta' => ['href' => 'https://example.test/bonus-1', 'type' => 'bonusprogram'],
        'id' => 'bonus-1',
        'accountId' => 'account-1',
        'name' => 'Клуб',
        'active' => true,
        'allAgents' => false,
        'agentTags' => ['vip', 2026],
        'earnRateRoublesToPoint' => 7,
        'spendRatePointsToRouble' => 4,
        'maxPaidRatePercents' => 50,
        'earnWhileRedeeming' => false,
        'postponedBonusesDelayDays' => 7,
        'welcomeBonusesEnabled' => true,
        'welcomeBonusesValue' => 100,
        'welcomeBonusesMode' => 'REGISTRATION',
        'allProducts' => true,
        'unknownField' => 'kept',
    ]);

    expect($bonusProgram->meta)->toBeInstanceOf(MetaDto::class);
    expect($bonusProgram->agentTags)->toBe(['vip', '2026']);
    expect($bonusProgram->welcomeBonusesMode)->toBe('REGISTRATION');
    expect($bonusProgram->allProducts)->toBeTrue();
    expect($bonusProgram->toArray()['unknownField'])->toBe('kept');
});

it('supports bonus program crud routes', function () {
    $this->client->willRespond('GET', 'entity/bonusprogram/bonus-1', ['id' => 'bonus-1', 'name' => 'Клуб']);
    $this->client->willRespond('POST', 'entity/bonusprogram', ['id' => 'bonus-1', 'name' => 'Клуб']);
    $this->client->willRespond('PUT', 'entity/bonusprogram/bonus-1', ['id' => 'bonus-1', 'active' => false]);

    $found = $this->api->getBonusProgramById('bonus-1', expand: 'agentTags');
    $created = $this->api->createBonusProgram(new BonusProgramDto(
        name: 'Клуб',
        active: true,
        allProducts: true,
        allAgents: false,
        earnRateRoublesToPoint: 7,
        spendRatePointsToRouble: 4,
        maxPaidRatePercents: 50,
    ));
    $updated = $this->api->updateBonusProgram('bonus-1', new BonusProgramDto(active: false));
    $this->api->deleteBonusProgram('bonus-1');

    expect($found)->toBeInstanceOf(BonusProgramDto::class);
    expect($created->name)->toBe('Клуб');
    expect($updated->active)->toBeFalse();
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/bonusprogram/bonus-1', 'payload' => ['expand' => 'agentTags']],
        ['method' => 'POST', 'uri' => 'entity/bonusprogram', 'payload' => [
            'name' => 'Клуб',
            'active' => true,
            'allAgents' => false,
            'earnRateRoublesToPoint' => 7,
            'spendRatePointsToRouble' => 4,
            'maxPaidRatePercents' => 50,
            'allProducts' => true,
        ]],
        ['method' => 'PUT', 'uri' => 'entity/bonusprogram/bonus-1', 'payload' => ['active' => false]],
        ['method' => 'DELETE', 'uri' => 'entity/bonusprogram/bonus-1', 'payload' => []],
    ]);
});

it('supports bonus program batch delete', function () {
    $this->client->willRespond('POST', 'entity/bonusprogram/delete', [
        ['meta' => ['href' => 'https://example.test/bonus-1', 'type' => 'bonusprogram']],
    ]);

    $deleted = $this->api->deleteBonusProgramsBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/bonus-1', type: 'bonusprogram')),
    ]));

    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('exposes bonus programs api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->bonusProgramsApi())->toBeInstanceOf(BonusProgramsApi::class);
    expect($sdk->bonusProgramsApi())->toBeInstanceOf(BonusProgramsApiInterface::class);
});
