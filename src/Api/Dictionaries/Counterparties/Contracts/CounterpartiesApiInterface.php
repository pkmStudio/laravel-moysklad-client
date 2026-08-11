<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\ContactPersonDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\ContactPersonListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\CounterpartyDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\CounterpartyListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\CounterpartyMetadataDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\NoteDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\NoteListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/counterparties`.
 */
interface CounterpartiesApiInterface extends MoySkladApiInterface
{
    /**
     * См. CounterpartiesApi::getCounterparties().
     */
    public function getCounterparties(int $limit = 1000, int $offset = 0, ?string $search = null, \Stringable|string|null $filter = null, ?string $expand = null, ?string $order = null): CounterpartyListDto;

    /**
     * См. CounterpartiesApi::getCounterpartyById().
     */
    public function getCounterpartyById(string $id, ?string $expand = null): CounterpartyDto;

    /**
     * См. CounterpartiesApi::createCounterparty().
     */
    public function createCounterparty(CounterpartyDto $counterparty, ?string $expand = null): CounterpartyDto;

    /**
     * См. CounterpartiesApi::createCounterpartiesBatch().
     */
    public function createCounterpartiesBatch(MoySkladDtoCollection $counterparties, ?string $expand = null): MoySkladDtoCollection;

    /**
     * См. CounterpartiesApi::updateCounterparty().
     */
    public function updateCounterparty(string $id, CounterpartyDto $counterparty, ?string $expand = null): CounterpartyDto;

    /**
     * См. CounterpartiesApi::deleteCounterparty().
     */
    public function deleteCounterparty(string $id): void;

    /**
     * См. CounterpartiesApi::deleteCounterpartiesBatch().
     */
    public function deleteCounterpartiesBatch(MoySkladDtoCollection $counterparties): MoySkladDtoCollection;

    /**
     * См. CounterpartiesApi::getCounterpartyMetadata().
     */
    public function getCounterpartyMetadata(?string $expand = null): CounterpartyMetadataDto;

    /**
     * См. CounterpartiesApi::getCounterpartyAccounts().
     */
    public function getCounterpartyAccounts(string $counterpartyId, int $limit = 1000, int $offset = 0): AccountListDto;

    /**
     * См. CounterpartiesApi::createCounterpartyAccount().
     */
    public function createCounterpartyAccount(string $counterpartyId, AccountDto $account): AccountDto;

    /**
     * См. CounterpartiesApi::getCounterpartyAccountById().
     */
    public function getCounterpartyAccountById(string $counterpartyId, string $accountId): AccountDto;

    /**
     * См. CounterpartiesApi::updateCounterpartyAccount().
     */
    public function updateCounterpartyAccount(string $counterpartyId, string $accountId, AccountDto $account): AccountDto;

    /**
     * См. CounterpartiesApi::deleteCounterpartyAccount().
     */
    public function deleteCounterpartyAccount(string $counterpartyId, string $accountId): void;

    /**
     * См. CounterpartiesApi::getCounterpartyContactPersons().
     */
    public function getCounterpartyContactPersons(string $counterpartyId, int $limit = 1000, int $offset = 0): ContactPersonListDto;

    /**
     * См. CounterpartiesApi::createCounterpartyContactPerson().
     */
    public function createCounterpartyContactPerson(string $counterpartyId, ContactPersonDto $contactPerson): ContactPersonDto;

    /**
     * См. CounterpartiesApi::getCounterpartyContactPersonById().
     */
    public function getCounterpartyContactPersonById(string $counterpartyId, string $contactPersonId): ContactPersonDto;

    /**
     * См. CounterpartiesApi::updateCounterpartyContactPerson().
     */
    public function updateCounterpartyContactPerson(string $counterpartyId, string $contactPersonId, ContactPersonDto $contactPerson): ContactPersonDto;

    /**
     * См. CounterpartiesApi::deleteCounterpartyContactPerson().
     */
    public function deleteCounterpartyContactPerson(string $counterpartyId, string $contactPersonId): void;

    /**
     * См. CounterpartiesApi::getCounterpartyNotes().
     */
    public function getCounterpartyNotes(string $counterpartyId, int $limit = 1000, int $offset = 0): NoteListDto;

    /**
     * См. CounterpartiesApi::createCounterpartyNote().
     */
    public function createCounterpartyNote(string $counterpartyId, NoteDto $note): NoteDto;

    /**
     * См. CounterpartiesApi::getCounterpartyNoteById().
     */
    public function getCounterpartyNoteById(string $counterpartyId, string $noteId): NoteDto;

    /**
     * См. CounterpartiesApi::updateCounterpartyNote().
     */
    public function updateCounterpartyNote(string $counterpartyId, string $noteId, NoteDto $note): NoteDto;

    /**
     * См. CounterpartiesApi::deleteCounterpartyNote().
     */
    public function deleteCounterpartyNote(string $counterpartyId, string $noteId): void;

    /**
     * См. CounterpartiesApi::getCounterpartyFiles().
     */
    public function getCounterpartyFiles(string $counterpartyId, int $limit = 1000, int $offset = 0): FileListDto;

    /**
     * См. CounterpartiesApi::addCounterpartyFiles().
     */
    public function addCounterpartyFiles(string $counterpartyId, MoySkladDtoCollection $files): MoySkladDtoCollection;

    /**
     * См. CounterpartiesApi::deleteCounterpartyFile().
     */
    public function deleteCounterpartyFile(string $counterpartyId, string $fileId): void;
}
