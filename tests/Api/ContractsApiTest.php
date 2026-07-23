<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\Contracts\ContractsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\ContractsApi;
use PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\DTOs\ContractDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\DTOs\ContractListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\Filters\ContractFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new ContractsApi($this->client);
});

it('gets contracts using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/contract', [
        'rows' => [['id' => 'contract-1', 'name' => 'Договор 1', 'contractType' => 'Sales']],
    ]);

    $result = $this->api->getContracts(
        filter: ContractFilter::make()->name('Договор 1')->archived(false),
    );

    expect($result)->toBeInstanceOf(ContractListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(ContractDto::class);
    expect($result->rows->all()[0]->contractType)->toBe('Sales');
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/contract',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=Договор 1;archived=false'],
    ]);
});

it('hydrates the contract dto shape without losing unknown fields', function () {
    $contract = ContractDto::fromArray([
        'name' => 'Договор 1',
        'moment' => '2026-07-23 12:00:00',
        'sum' => 120000,
        'contractType' => 'Commission',
        'rewardType' => 'PercentOfSales',
        'agent' => ['meta' => ['href' => 'https://example.test/counterparty']],
        'unknownField' => 'kept',
    ]);

    expect($contract->sum)->toBe(120000);
    expect($contract->rewardType)->toBe('PercentOfSales');
    expect($contract->agent['meta']['href'])->toBe('https://example.test/counterparty');
    expect($contract->toArray()['unknownField'])->toBe('kept');
});

it('supports contract crud routes', function () {
    $this->client->willRespond('GET', 'entity/contract/contract-1', ['id' => 'contract-1', 'name' => 'Договор 1']);
    $this->client->willRespond('POST', 'entity/contract', ['id' => 'contract-1', 'name' => 'Договор 1']);
    $this->client->willRespond('PUT', 'entity/contract/contract-1', ['id' => 'contract-1', 'name' => 'Договор 2']);

    $found = $this->api->getContractById('contract-1');
    $created = $this->api->createContract(new ContractDto(name: 'Договор 1'));
    $updated = $this->api->updateContract('contract-1', new ContractDto(name: 'Договор 2'));
    $this->api->deleteContract('contract-1');

    expect($found)->toBeInstanceOf(ContractDto::class);
    expect($created->name)->toBe('Договор 1');
    expect($updated->name)->toBe('Договор 2');
    expect($this->client->calls)->toBe([
        ['method' => 'GET', 'uri' => 'entity/contract/contract-1', 'payload' => []],
        ['method' => 'POST', 'uri' => 'entity/contract', 'payload' => ['name' => 'Договор 1']],
        ['method' => 'PUT', 'uri' => 'entity/contract/contract-1', 'payload' => ['name' => 'Договор 2']],
        ['method' => 'DELETE', 'uri' => 'entity/contract/contract-1', 'payload' => []],
    ]);
});

it('supports contract batch routes', function () {
    $this->client->willRespond('POST', 'entity/contract/batch', [
        ['id' => 'contract-1', 'name' => 'Договор 1'],
    ]);
    $this->client->willRespond('POST', 'entity/contract/delete', [
        ['meta' => ['href' => 'https://example.test/contract-1', 'type' => 'contract']],
    ]);

    $created = $this->api->createContractsBatch(new MoySkladDtoCollection([
        new ContractDto(name: 'Договор 1'),
    ]));
    $deleted = $this->api->deleteContractsBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/contract-1', type: 'contract')),
    ]));

    expect($created->all()[0])->toBeInstanceOf(ContractDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
});

it('supports contract metadata attribute routes', function () {
    $this->client->willRespond('GET', 'entity/contract/metadata', [
        'attributes' => [['id' => 'attr-1', 'name' => 'Тип']],
        'states' => [['id' => 'state-1', 'name' => 'Подписан']],
    ]);
    $this->client->willRespond('GET', 'entity/contract/metadata/attributes', [
        'rows' => [['id' => 'attr-1', 'name' => 'Тип']],
    ]);
    $this->client->willRespond('POST', 'entity/contract/metadata/attributes', ['id' => 'attr-1', 'name' => 'Тип']);
    $this->client->willRespond('GET', 'entity/contract/metadata/attributes/attr-1', ['id' => 'attr-1', 'name' => 'Тип']);
    $this->client->willRespond('PUT', 'entity/contract/metadata/attributes/attr-1', ['id' => 'attr-1', 'name' => 'Тип 2']);

    $metadata = $this->api->getContractMetadata();
    $attributes = $this->api->getContractMetadataAttributes();
    $created = $this->api->createContractMetadataAttribute(new AttributeMetaInfoDto(name: 'Тип', type: 'string'));
    $found = $this->api->getContractMetadataAttributeById('attr-1');
    $updated = $this->api->updateContractMetadataAttribute('attr-1', new AttributeMetaInfoDto(name: 'Тип 2'));
    $this->api->deleteContractMetadataAttribute('attr-1');

    expect($metadata)->toBeInstanceOf(MetadataDto::class);
    expect($attributes)->toBeInstanceOf(AttributeMetaInfoListDto::class);
    expect($created->name)->toBe('Тип');
    expect($found->id)->toBe('attr-1');
    expect($updated->name)->toBe('Тип 2');
});

it('supports contract metadata state routes', function () {
    $this->client->willRespond('GET', 'entity/contract/metadata/states/state-1', [
        'id' => 'state-1',
        'name' => 'Подписан',
        'stateType' => 'Regular',
    ]);
    $this->client->willRespond('PUT', 'entity/contract/metadata/states/state-1', [
        'id' => 'state-1',
        'name' => 'Архив',
        'stateType' => 'Regular',
    ]);

    $found = $this->api->getContractMetadataStateById('state-1');
    $updated = $this->api->updateContractMetadataStateById('state-1', new StateDto(name: 'Архив'));
    $this->api->deleteContractMetadataStateById('state-1');

    expect($found)->toBeInstanceOf(StateDto::class);
    expect($found->stateType)->toBe('Regular');
    expect($updated->name)->toBe('Архив');
    expect($this->client->calls)->toContain(
        ['method' => 'DELETE', 'uri' => 'entity/contract/metadata/states/state-1', 'payload' => []],
    );
});

it('exposes contracts api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->contractsApi())->toBeInstanceOf(ContractsApi::class);
    expect($sdk->contractsApi())->toBeInstanceOf(ContractsApiInterface::class);
});
