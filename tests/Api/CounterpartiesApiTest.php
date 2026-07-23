<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\CounterpartiesApi;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\ContactPersonDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\ContactPersonListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\CounterpartyDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\CounterpartyListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\CounterpartyMetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaReferenceDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\NoteDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\NoteListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\Filters\CounterpartyFilter;
use PkmStudio\MoySkladClient\MoySkladClientSdk;
use PkmStudio\MoySkladClient\Tests\Fixtures\FakeMoySkladClient;

beforeEach(function () {
    $this->client = new FakeMoySkladClient;
    $this->api = new CounterpartiesApi($this->client);
});

it('gets counterparties using a typed filter', function () {
    $this->client->willRespond('GET', 'entity/counterparty', [
        'rows' => [['id' => 'counterparty-1', 'name' => 'ООО Радуга']],
    ]);

    $result = $this->api->getCounterparties(
        filter: CounterpartyFilter::make()->name('ООО Радуга')->inn('125152124152')->archived(false),
    );

    expect($result)->toBeInstanceOf(CounterpartyListDto::class);
    expect($result->rows->all()[0])->toBeInstanceOf(CounterpartyDto::class);
    expect($this->client->calls[0])->toBe([
        'method' => 'GET',
        'uri' => 'entity/counterparty',
        'payload' => ['limit' => 1000, 'offset' => 0, 'filter' => 'name=ООО Радуга;inn=125152124152;archived=false'],
    ]);
});

it('hydrates the counterparty dto shape without losing unknown fields', function () {
    $counterparty = CounterpartyDto::fromArray([
        'name' => 'ООО Радуга',
        'companyType' => 'legal',
        'actualAddressFull' => ['city' => 'Москва'],
        'accounts' => ['rows' => [['accountNumber' => '40702810']]],
        'contactpersons' => ['rows' => [['name' => 'Петр']]],
        'notes' => ['rows' => [['description' => 'Позвонить']]],
        'files' => ['rows' => [['filename' => 'doc.pdf']]],
        'tags' => ['vip'],
        'unknownField' => 'kept',
    ]);

    expect($counterparty->companyType)->toBe('legal');
    expect($counterparty->actualAddressFull['city'])->toBe('Москва');
    expect($counterparty->accounts?->rows->all()[0])->toBeInstanceOf(AccountDto::class);
    expect($counterparty->contactpersons?->rows->all()[0])->toBeInstanceOf(ContactPersonDto::class);
    expect($counterparty->notes?->rows->all()[0])->toBeInstanceOf(NoteDto::class);
    expect($counterparty->files?->rows->all()[0])->toBeInstanceOf(FileDto::class);
    expect($counterparty->toArray()['unknownField'])->toBe('kept');
});

it('supports counterparty crud metadata and batch routes', function () {
    $this->client->willRespond('GET', 'entity/counterparty/counterparty-1', ['id' => 'counterparty-1', 'name' => 'ООО Радуга']);
    $this->client->willRespond('POST', 'entity/counterparty', ['id' => 'counterparty-1', 'name' => 'ООО Радуга']);
    $this->client->willRespond('PUT', 'entity/counterparty/counterparty-1', ['id' => 'counterparty-1', 'archived' => true]);
    $this->client->willRespond('POST', 'entity/counterparty/batch', [['id' => 'counterparty-1', 'name' => 'ООО Радуга']]);
    $this->client->willRespond('POST', 'entity/counterparty/delete', [
        ['meta' => ['href' => 'https://example.test/counterparty-1', 'type' => 'counterparty']],
    ]);
    $this->client->willRespond('GET', 'entity/counterparty/metadata', [
        'createShared' => true,
        'tags' => ['vip'],
        'states' => [['name' => 'Новый']],
    ]);

    $found = $this->api->getCounterpartyById('counterparty-1');
    $created = $this->api->createCounterparty(new CounterpartyDto(name: 'ООО Радуга', companyType: 'legal'));
    $updated = $this->api->updateCounterparty('counterparty-1', new CounterpartyDto(archived: true));
    $batch = $this->api->createCounterpartiesBatch(new MoySkladDtoCollection([
        new CounterpartyDto(name: 'ООО Радуга'),
    ]));
    $deleted = $this->api->deleteCounterpartiesBatch(new MoySkladDtoCollection([
        new MetaReferenceDto(new MetaDto(href: 'https://example.test/counterparty-1', type: 'counterparty')),
    ]));
    $metadata = $this->api->getCounterpartyMetadata();
    $this->api->deleteCounterparty('counterparty-1');

    expect($found)->toBeInstanceOf(CounterpartyDto::class);
    expect($created->name)->toBe('ООО Радуга');
    expect($updated->archived)->toBeTrue();
    expect($batch->all()[0])->toBeInstanceOf(CounterpartyDto::class);
    expect($deleted->all()[0])->toBeInstanceOf(DeleteResultDto::class);
    expect($metadata)->toBeInstanceOf(CounterpartyMetadataDto::class);
    expect($metadata->tags)->toBe(['vip']);
});

it('supports counterparty account routes', function () {
    $this->client->willRespond('GET', 'entity/counterparty/counterparty-1/accounts', [
        'rows' => [['id' => 'account-1', 'accountNumber' => '40702810']],
    ]);
    $this->client->willRespond('POST', 'entity/counterparty/counterparty-1/accounts', [
        'id' => 'account-1',
        'accountNumber' => '40702810',
    ]);
    $this->client->willRespond('GET', 'entity/counterparty/counterparty-1/accounts/account-1', [
        'id' => 'account-1',
        'accountNumber' => '40702810',
    ]);
    $this->client->willRespond('PUT', 'entity/counterparty/counterparty-1/accounts/account-1', [
        'id' => 'account-1',
        'bankName' => 'ПАО Сбербанк',
    ]);

    $list = $this->api->getCounterpartyAccounts('counterparty-1');
    $created = $this->api->createCounterpartyAccount('counterparty-1', new AccountDto(accountNumber: '40702810'));
    $found = $this->api->getCounterpartyAccountById('counterparty-1', 'account-1');
    $updated = $this->api->updateCounterpartyAccount('counterparty-1', 'account-1', new AccountDto(bankName: 'ПАО Сбербанк'));
    $this->api->deleteCounterpartyAccount('counterparty-1', 'account-1');

    expect($list)->toBeInstanceOf(AccountListDto::class);
    expect($list->rows->all()[0])->toBeInstanceOf(AccountDto::class);
    expect($created->accountNumber)->toBe('40702810');
    expect($found)->toBeInstanceOf(AccountDto::class);
    expect($updated->bankName)->toBe('ПАО Сбербанк');
});

it('supports counterparty contact person routes', function () {
    $this->client->willRespond('GET', 'entity/counterparty/counterparty-1/contactpersons', [
        'rows' => [['id' => 'contact-1', 'name' => 'Петр']],
    ]);
    $this->client->willRespond('POST', 'entity/counterparty/counterparty-1/contactpersons', [
        'id' => 'contact-1',
        'name' => 'Петр',
    ]);
    $this->client->willRespond('GET', 'entity/counterparty/counterparty-1/contactpersons/contact-1', [
        'id' => 'contact-1',
        'name' => 'Петр',
    ]);
    $this->client->willRespond('PUT', 'entity/counterparty/counterparty-1/contactpersons/contact-1', [
        'id' => 'contact-1',
        'name' => 'Иван',
    ]);

    $list = $this->api->getCounterpartyContactPersons('counterparty-1');
    $created = $this->api->createCounterpartyContactPerson('counterparty-1', new ContactPersonDto(name: 'Петр'));
    $found = $this->api->getCounterpartyContactPersonById('counterparty-1', 'contact-1');
    $updated = $this->api->updateCounterpartyContactPerson('counterparty-1', 'contact-1', new ContactPersonDto(name: 'Иван'));
    $this->api->deleteCounterpartyContactPerson('counterparty-1', 'contact-1');

    expect($list)->toBeInstanceOf(ContactPersonListDto::class);
    expect($list->rows->all()[0])->toBeInstanceOf(ContactPersonDto::class);
    expect($created->name)->toBe('Петр');
    expect($found)->toBeInstanceOf(ContactPersonDto::class);
    expect($updated->name)->toBe('Иван');
});

it('supports counterparty note routes', function () {
    $this->client->willRespond('GET', 'entity/counterparty/counterparty-1/notes', [
        'rows' => [['id' => 'note-1', 'description' => 'Позвонить']],
    ]);
    $this->client->willRespond('POST', 'entity/counterparty/counterparty-1/notes', [
        'id' => 'note-1',
        'description' => 'Позвонить',
    ]);
    $this->client->willRespond('GET', 'entity/counterparty/counterparty-1/notes/note-1', [
        'id' => 'note-1',
        'description' => 'Позвонить',
    ]);
    $this->client->willRespond('PUT', 'entity/counterparty/counterparty-1/notes/note-1', [
        'id' => 'note-1',
        'description' => 'Написать',
    ]);

    $list = $this->api->getCounterpartyNotes('counterparty-1');
    $created = $this->api->createCounterpartyNote('counterparty-1', new NoteDto(description: 'Позвонить'));
    $found = $this->api->getCounterpartyNoteById('counterparty-1', 'note-1');
    $updated = $this->api->updateCounterpartyNote('counterparty-1', 'note-1', new NoteDto(description: 'Написать'));
    $this->api->deleteCounterpartyNote('counterparty-1', 'note-1');

    expect($list)->toBeInstanceOf(NoteListDto::class);
    expect($list->rows->all()[0])->toBeInstanceOf(NoteDto::class);
    expect($created->description)->toBe('Позвонить');
    expect($found)->toBeInstanceOf(NoteDto::class);
    expect($updated->description)->toBe('Написать');
});

it('supports counterparty file routes', function () {
    $this->client->willRespond('GET', 'entity/counterparty/counterparty-1/files', [
        'rows' => [['filename' => 'doc.pdf']],
    ]);
    $this->client->willRespond('POST', 'entity/counterparty/counterparty-1/files', [
        ['filename' => 'doc.pdf'],
    ]);

    $list = $this->api->getCounterpartyFiles('counterparty-1');
    $added = $this->api->addCounterpartyFiles('counterparty-1', new MoySkladDtoCollection([
        new FileUploadDto(filename: 'doc.pdf', content: 'SGVsbG8='),
    ]));
    $this->api->deleteCounterpartyFile('counterparty-1', 'file-1');

    expect($list)->toBeInstanceOf(FileListDto::class);
    expect($list->rows->all()[0])->toBeInstanceOf(FileDto::class);
    expect($added->all()[0])->toBeInstanceOf(FileDto::class);
});

it('exposes counterparties api from the sdk root', function () {
    $sdk = new MoySkladClientSdk($this->client);

    expect($sdk->counterpartiesApi())->toBeInstanceOf(CounterpartiesApi::class);
});
