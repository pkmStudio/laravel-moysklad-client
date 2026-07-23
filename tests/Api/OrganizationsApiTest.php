<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\Organizations\OrganizationsApi;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Organizations\DTOs\OrganizationDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Organizations\DTOs\OrganizationListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Organizations\Filters\OrganizationFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new OrganizationsApi($this->client);
});

it('gets organizations using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/organization', [
        'rows' => [['id' => 'organization-1', 'name' => 'ОАО СветПром']],
    ]);

    $result = $this->api->getOrganizations(
        filter: OrganizationFilter::make()->name('ОАО СветПром')->inn('87654321')->archived(false),
    );

    expect($result)->toBeInstanceOf(OrganizationListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(OrganizationDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/organization',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=ОАО СветПром;inn=87654321;archived=false'],
    ]);
});

it('hydrates the organization dto shape without losing unknown fields', function () {
    $organization = OrganizationDto::fromArray([
        'name' => 'ОАО СветПром',
        'legalTitle' => 'ООО Великое Свет Пром',
        'actualAddressFull' => ['city' => 'Москва'],
        'accounts' => ['rows' => [['accountNumber' => '40702810']]],
        'payerVat' => true,
        'unknownField' => 'kept',
    ]);

    expect($organization->legalTitle)->toBe('ООО Великое Свет Пром');
    expect($organization->actualAddressFull['city'])->toBe('Москва');
    expect($organization->accounts?->rows->all()[0])->toBeInstanceOf(AccountDto::class);
    expect($organization->payerVat)->toBeTrue();
    expect($organization->toArray()['unknownField'])->toBe('kept');
});

it('supports organization crud metadata and batch routes', function () {
    $this->client->willRespond('GET', 'entity/organization/organization-1', ['id' => 'organization-1', 'name' => 'ОАО СветПром']);
    $this->client->willRespond('POST', 'entity/organization', ['id' => 'organization-1', 'name' => 'ОАО СветПром']);
    $this->client->willRespond('PUT', 'entity/organization/organization-1', ['id' => 'organization-1', 'archived' => true]);
    $this->client->willRespond('POST', 'entity/organization/batch', [['id' => 'organization-1', 'name' => 'ОАО СветПром']]);
    $this->client->willRespond('POST', 'entity/organization/delete', [
        ['meta' => ['href' => 'https://example.test/organization-1', 'type' => 'organization']],
    ]);
    $this->client->willRespond('GET', 'entity/organization/metadata', [
        'attributes' => [['id' => 'attr-1', 'name' => 'Класс']],
    ]);

    $found = $this->api->getOrganizationById('organization-1');
    $created = $this->api->createOrganization(new OrganizationDto(name: 'ОАО СветПром', legalTitle: 'ООО Великое Свет Пром'));
    $updated = $this->api->updateOrganization('organization-1', new OrganizationDto(archived: true));
    $batch = $this->api->createOrganizationsBatch(new MoySkladDtoCollection([
        new OrganizationDto(name: 'ОАО СветПром'),
    ]));
    $deleted = $this->api->deleteOrganizationsBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/organization-1', type: 'organization')),
    ]));
    $metadata = $this->api->getOrganizationMetadata();
    $this->api->deleteOrganization('organization-1');

    expect($found)->toBeInstanceOf(OrganizationDto::class);
    expect($created->name)->toBe('ОАО СветПром');
    expect($updated->archived)->toBeTrue();
    expect($batch->all()[0])->toBeInstanceOf(OrganizationDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
    expect($metadata)->toBeInstanceOf(MetadataDto::class);
});

it('supports organization metadata attribute routes', function () {
    $this->client->willRespond('GET', 'entity/organization/metadata/attributes', [
        'rows' => [['id' => 'attr-1', 'name' => 'Класс']],
    ]);
    $this->client->willRespond('POST', 'entity/organization/metadata/attributes', [
        'id' => 'attr-1',
        'name' => 'Класс',
    ]);
    $this->client->willRespond('GET', 'entity/organization/metadata/attributes/attr-1', [
        'id' => 'attr-1',
        'name' => 'Класс',
    ]);
    $this->client->willRespond('PUT', 'entity/organization/metadata/attributes/attr-1', [
        'id' => 'attr-1',
        'name' => 'Сегмент',
    ]);

    $attributes = $this->api->getOrganizationMetadataAttributes();
    $created = $this->api->createOrganizationMetadataAttribute(new AttributeMetaInfoDto(name: 'Класс', type: 'string'));
    $found = $this->api->getOrganizationMetadataAttributeById('attr-1');
    $updated = $this->api->updateOrganizationMetadataAttributeById('attr-1', new AttributeMetaInfoDto(name: 'Сегмент'));
    $this->api->deleteOrganizationMetadataAttributeById('attr-1');

    expect($attributes)->toBeInstanceOf(AttributeMetaInfoListDto::class);
    expect($attributes->rows->all()[0])->toBeInstanceOf(AttributeMetaInfoDto::class);
    expect($created)->toBeInstanceOf(AttributeMetaInfoDto::class);
    expect($found)->toBeInstanceOf(AttributeMetaInfoDto::class);
    expect($updated->name)->toBe('Сегмент');
});

it('supports organization account routes', function () {
    $this->client->willRespond('GET', 'entity/organization/organization-1/accounts', [
        'rows' => [['id' => 'account-1', 'accountNumber' => '40702810']],
    ]);
    $this->client->willRespond('POST', 'entity/organization/organization-1/accounts', [
        'id' => 'account-1',
        'accountNumber' => '40702810',
    ]);
    $this->client->willRespond('POST', 'entity/organization/organization-1/accounts/delete', [
        ['meta' => ['href' => 'https://example.test/account-1', 'type' => 'account']],
    ]);
    $this->client->willRespond('GET', 'entity/organization/organization-1/accounts/account-1', [
        'id' => 'account-1',
        'accountNumber' => '40702810',
    ]);
    $this->client->willRespond('PUT', 'entity/organization/organization-1/accounts/account-1', [
        'id' => 'account-1',
        'bankName' => 'ПАО Сбербанк',
    ]);

    $list = $this->api->getOrganizationAccounts('organization-1');
    $created = $this->api->updateOrganizationAccounts('organization-1', new AccountDto(accountNumber: '40702810'));
    $deleted = $this->api->deleteOrganizationAccountsBatch('organization-1', new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/account-1', type: 'account')),
    ]));
    $found = $this->api->getOrganizationAccountById('organization-1', 'account-1');
    $updated = $this->api->updateOrganizationAccount('organization-1', 'account-1', new AccountDto(bankName: 'ПАО Сбербанк'));
    $this->api->deleteOrganizationAccount('organization-1', 'account-1');

    expect($list)->toBeInstanceOf(AccountListDto::class);
    expect($list->rows->all()[0])->toBeInstanceOf(AccountDto::class);
    expect($created->accountNumber)->toBe('40702810');
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
    expect($found)->toBeInstanceOf(AccountDto::class);
    expect($updated->bankName)->toBe('ПАО Сбербанк');
    expect($this->client->calls[1]['method'])->toBe('POST');
    expect($this->client->calls[1]['uri'])->toBe('entity/organization/organization-1/accounts');
});

it('exposes organizations api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->organizationsApi())->toBeInstanceOf(OrganizationsApi::class);
});
