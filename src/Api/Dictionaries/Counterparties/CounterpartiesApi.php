<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties;

use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\Contracts\CounterpartiesApiInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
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
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\NoteDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs\NoteListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class CounterpartiesApi implements CounterpartiesApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список контрагентов.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/counterparty` через Laravel transport.
     * 3. Возвращает ответ как `CounterpartyListDto` с коллекцией `CounterpartyDto` в `rows`.
     *
     * @return CounterpartyListDto
     */
    public function getCounterparties(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): CounterpartyListDto {
        return CounterpartyListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Counterparty->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Получает контрагента по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/counterparty/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `CounterpartyDto`.
     *
     * @return CounterpartyDto
     */
    public function getCounterpartyById(string $id, ?string $expand = null): CounterpartyDto
    {
        return CounterpartyDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Counterparty->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает контрагента.
     *
     * Шаги:
     * 1. Принимает `CounterpartyDto` с полями контрагента.
     * 2. Сериализует DTO в JSON payload.
     * 3. Выполняет `POST entity/counterparty`.
     * 4. Возвращает созданного контрагента как `CounterpartyDto`.
     *
     * @return CounterpartyDto
     */
    public function createCounterparty(CounterpartyDto $counterparty, ?string $expand = null): CounterpartyDto
    {
        return CounterpartyDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Counterparty->endpoint(),
            $counterparty,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет контрагентов пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `CounterpartyDto`.
     * 2. Выполняет `POST entity/counterparty/batch`.
     * 3. Возвращает результат как коллекцию `CounterpartyDto`.
     *
     * @return MoySkladDtoCollection<CounterpartyDto>
     */
    public function createCounterpartiesBatch(
        MoySkladDtoCollection $counterparties,
        ?string $expand = null,
    ): MoySkladDtoCollection {
        return MoySkladDtoCollection::fromBatchRows(CounterpartyDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Counterparty->endpoint().'/batch',
            $counterparties,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет контрагента по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/counterparty/{id}`.
     * 2. Сериализует `CounterpartyDto` в JSON payload.
     * 3. Выполняет `PUT entity/counterparty/{id}`.
     * 4. Возвращает обновленного контрагента как `CounterpartyDto`.
     *
     * @return CounterpartyDto
     */
    public function updateCounterparty(string $id, CounterpartyDto $counterparty, ?string $expand = null): CounterpartyDto
    {
        return CounterpartyDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Counterparty->endpoint()."/{$id}",
            $counterparty,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет контрагента по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/counterparty/{id}`.
     * 2. Выполняет `DELETE entity/counterparty/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteCounterparty(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Counterparty->endpoint()."/{$id}"));
    }

    /**
     * Удаляет контрагентов пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых контрагентов.
     * 2. Выполняет `POST entity/counterparty/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteCounterpartiesBatch(MoySkladDtoCollection $counterparties): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Counterparty->endpoint().'/delete',
            $counterparties,
        ))->array());
    }

    /**
     * Получает метаданные контрагентов.
     *
     * Шаги:
     * 1. Выполняет `GET entity/counterparty/metadata`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает `CounterpartyMetadataDto`.
     *
     * @return CounterpartyMetadataDto
     */
    public function getCounterpartyMetadata(?string $expand = null): CounterpartyMetadataDto
    {
        return CounterpartyMetadataDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Counterparty->endpoint().'/metadata',
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает счета контрагента.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` в `entity/counterparty/{id}/accounts`.
     * 2. Передает параметры пагинации.
     * 3. Возвращает список счетов как `AccountListDto`.
     *
     * @return AccountListDto
     */
    public function getCounterpartyAccounts(
        string $counterpartyId,
        int $limit = 1000,
        int $offset = 0,
    ): AccountListDto {
        return AccountListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/accounts",
            $this->query(compact('limit', 'offset')),
        ))->array());
    }

    /**
     * Создает счет контрагента.
     *
     * Шаги:
     * 1. Принимает `AccountDto`.
     * 2. Выполняет `POST entity/counterparty/{id}/accounts`.
     * 3. Возвращает созданный счет как `AccountDto`.
     *
     * @return AccountDto
     */
    public function createCounterpartyAccount(string $counterpartyId, AccountDto $account): AccountDto
    {
        return AccountDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/accounts",
            $account,
        ))->array());
    }

    /**
     * Получает счет контрагента по ID.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` и `$accountId`.
     * 2. Выполняет `GET entity/counterparty/{id}/accounts/{accountId}`.
     * 3. Возвращает счет как `AccountDto`.
     *
     * @return AccountDto
     */
    public function getCounterpartyAccountById(string $counterpartyId, string $accountId): AccountDto
    {
        return AccountDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/accounts/{$accountId}",
        ))->array());
    }

    /**
     * Обновляет счет контрагента.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` и `$accountId`.
     * 2. Выполняет `PUT entity/counterparty/{id}/accounts/{accountId}`.
     * 3. Возвращает обновленный счет как `AccountDto`.
     *
     * @return AccountDto
     */
    public function updateCounterpartyAccount(string $counterpartyId, string $accountId, AccountDto $account): AccountDto
    {
        return AccountDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/accounts/{$accountId}",
            $account,
        ))->array());
    }

    /**
     * Удаляет счет контрагента.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` и `$accountId`.
     * 2. Выполняет `DELETE entity/counterparty/{id}/accounts/{accountId}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteCounterpartyAccount(string $counterpartyId, string $accountId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/accounts/{$accountId}",
        ));
    }

    /**
     * Получает контактные лица контрагента.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` в `entity/counterparty/{id}/contactpersons`.
     * 2. Передает параметры пагинации.
     * 3. Возвращает список контактных лиц как `ContactPersonListDto`.
     *
     * @return ContactPersonListDto
     */
    public function getCounterpartyContactPersons(
        string $counterpartyId,
        int $limit = 1000,
        int $offset = 0,
    ): ContactPersonListDto {
        return ContactPersonListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/contactpersons",
            $this->query(compact('limit', 'offset')),
        ))->array());
    }

    /**
     * Создает контактное лицо контрагента.
     *
     * Шаги:
     * 1. Принимает `ContactPersonDto`.
     * 2. Выполняет `POST entity/counterparty/{id}/contactpersons`.
     * 3. Возвращает созданное контактное лицо как `ContactPersonDto`.
     *
     * @return ContactPersonDto
     */
    public function createCounterpartyContactPerson(
        string $counterpartyId,
        ContactPersonDto $contactPerson,
    ): ContactPersonDto {
        return ContactPersonDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/contactpersons",
            $contactPerson,
        ))->array());
    }

    /**
     * Получает контактное лицо контрагента по ID.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` и `$contactPersonId`.
     * 2. Выполняет `GET entity/counterparty/{id}/contactpersons/{contactPersonId}`.
     * 3. Возвращает контактное лицо как `ContactPersonDto`.
     *
     * @return ContactPersonDto
     */
    public function getCounterpartyContactPersonById(string $counterpartyId, string $contactPersonId): ContactPersonDto
    {
        return ContactPersonDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/contactpersons/{$contactPersonId}",
        ))->array());
    }

    /**
     * Обновляет контактное лицо контрагента.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` и `$contactPersonId`.
     * 2. Выполняет `PUT entity/counterparty/{id}/contactpersons/{contactPersonId}`.
     * 3. Возвращает обновленное контактное лицо как `ContactPersonDto`.
     *
     * @return ContactPersonDto
     */
    public function updateCounterpartyContactPerson(
        string $counterpartyId,
        string $contactPersonId,
        ContactPersonDto $contactPerson,
    ): ContactPersonDto {
        return ContactPersonDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/contactpersons/{$contactPersonId}",
            $contactPerson,
        ))->array());
    }

    /**
     * Удаляет контактное лицо контрагента.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` и `$contactPersonId`.
     * 2. Выполняет `DELETE entity/counterparty/{id}/contactpersons/{contactPersonId}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteCounterpartyContactPerson(string $counterpartyId, string $contactPersonId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/contactpersons/{$contactPersonId}",
        ));
    }

    /**
     * Получает события контрагента.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` в `entity/counterparty/{id}/notes`.
     * 2. Передает параметры пагинации.
     * 3. Возвращает список событий как `NoteListDto`.
     *
     * @return NoteListDto
     */
    public function getCounterpartyNotes(string $counterpartyId, int $limit = 1000, int $offset = 0): NoteListDto
    {
        return NoteListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/notes",
            $this->query(compact('limit', 'offset')),
        ))->array());
    }

    /**
     * Создает событие контрагента.
     *
     * Шаги:
     * 1. Принимает `NoteDto`.
     * 2. Выполняет `POST entity/counterparty/{id}/notes`.
     * 3. Возвращает созданное событие как `NoteDto`.
     *
     * @return NoteDto
     */
    public function createCounterpartyNote(string $counterpartyId, NoteDto $note): NoteDto
    {
        return NoteDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/notes",
            $note,
        ))->array());
    }

    /**
     * Получает событие контрагента по ID.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` и `$noteId`.
     * 2. Выполняет `GET entity/counterparty/{id}/notes/{noteId}`.
     * 3. Возвращает событие как `NoteDto`.
     *
     * @return NoteDto
     */
    public function getCounterpartyNoteById(string $counterpartyId, string $noteId): NoteDto
    {
        return NoteDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/notes/{$noteId}",
        ))->array());
    }

    /**
     * Обновляет событие контрагента.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` и `$noteId`.
     * 2. Выполняет `PUT entity/counterparty/{id}/notes/{noteId}`.
     * 3. Возвращает обновленное событие как `NoteDto`.
     *
     * @return NoteDto
     */
    public function updateCounterpartyNote(string $counterpartyId, string $noteId, NoteDto $note): NoteDto
    {
        return NoteDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/notes/{$noteId}",
            $note,
        ))->array());
    }

    /**
     * Удаляет событие контрагента.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` и `$noteId`.
     * 2. Выполняет `DELETE entity/counterparty/{id}/notes/{noteId}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteCounterpartyNote(string $counterpartyId, string $noteId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/notes/{$noteId}",
        ));
    }

    /**
     * Получает файлы контрагента.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` в `entity/counterparty/{id}/files`.
     * 2. Передает параметры пагинации.
     * 3. Возвращает список файлов как `FileListDto`.
     *
     * @return FileListDto
     */
    public function getCounterpartyFiles(string $counterpartyId, int $limit = 1000, int $offset = 0): FileListDto
    {
        return FileListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/files",
            $this->query(compact('limit', 'offset')),
        ))->array());
    }

    /**
     * Добавляет файлы к контрагенту.
     *
     * Шаги:
     * 1. Принимает коллекцию `FileUploadDto` с `filename` и Base64 `content`.
     * 2. Выполняет `POST entity/counterparty/{id}/files`.
     * 3. Возвращает массив файлов как коллекцию `FileDto`.
     *
     * @return MoySkladDtoCollection<FileDto>
     */
    public function addCounterpartyFiles(string $counterpartyId, MoySkladDtoCollection $files): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(FileDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/files",
            $files,
        ))->array());
    }

    /**
     * Удаляет файл контрагента.
     *
     * Шаги:
     * 1. Подставляет `$counterpartyId` и `$fileId`.
     * 2. Выполняет `DELETE entity/counterparty/{id}/files/{fileId}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteCounterpartyFile(string $counterpartyId, string $fileId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::Counterparty->endpoint()."/{$counterpartyId}/files/{$fileId}",
        ));
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    private function query(array $query): array
    {
        return array_filter(array_map(
            static fn (mixed $value): mixed => $value instanceof \Stringable ? (string) $value : $value,
            $query,
        ), static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}
