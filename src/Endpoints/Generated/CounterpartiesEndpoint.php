<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Counterparties` из Remap 1.2.
 */
final readonly class CounterpartiesEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Добавить файлы к контрагенту.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/files`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/counterparty/{id}/files` через Laravel transport.
     * 5. Возвращает ответ как `FileDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `FileUpload`.
     * @return FileDto
     */
    public function addCounterpartyFiles(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\FileDto
    {
        $response = $this->operation(
            'addCounterpartyFiles',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FileDto::class, $response);
    }

    /**
     * Создать или изменить контрагентов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/counterparty/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Counterparty`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createCounterpartiesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createCounterpartiesBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/counterparty` через Laravel transport.
     * 5. Возвращает ответ как `CounterpartyDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Counterparty`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CounterpartyDto
     */
    public function createCounterparty(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CounterpartyDto
    {
        $response = $this->operation(
            'createCounterparty',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CounterpartyDto::class, $response);
    }

    /**
     * Создать счёт контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/accounts`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/counterparty/{id}/accounts` через Laravel transport.
     * 5. Возвращает ответ как `AccountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Account`.
     * @return AccountDto
     */
    public function createCounterpartyAccount(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AccountDto
    {
        $response = $this->operation(
            'createCounterpartyAccount',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AccountDto::class, $response);
    }

    /**
     * Создать контактное лицо контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/contactpersons`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/counterparty/{id}/contactpersons` через Laravel transport.
     * 5. Возвращает ответ как `ContactPersonDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ContactPerson`.
     * @return ContactPersonDto
     */
    public function createCounterpartyContactPerson(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\ContactPersonDto
    {
        $response = $this->operation(
            'createCounterpartyContactPerson',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ContactPersonDto::class, $response);
    }

    /**
     * Создать событие контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/notes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/counterparty/{id}/notes` через Laravel transport.
     * 5. Возвращает ответ как `NoteDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Note`.
     * @return NoteDto
     */
    public function createCounterpartyNote(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\NoteDto
    {
        $response = $this->operation(
            'createCounterpartyNote',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\NoteDto::class, $response);
    }

    /**
     * Удалить контрагентов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/counterparty/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Counterparty`.
     * @return DeleteRowResultDto
     */
    public function deleteCounterpartiesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteCounterpartiesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/counterparty/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCounterparty(string $id): array
    {
        $response = $this->operation(
            'deleteCounterparty',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить счёт контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/accounts/{accountId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/counterparty/{id}/accounts/{accountId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $accountId Path-параметр `accountId`.
     * @return array<string, mixed>
     */
    public function deleteCounterpartyAccount(string $id, string $accountId): array
    {
        $response = $this->operation(
            'deleteCounterpartyAccount',
            path: ['id' => $id, 'accountId' => $accountId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить контактное лицо контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/contactpersons/{contactPersonId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/counterparty/{id}/contactpersons/{contactPersonId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $contactPersonId Path-параметр `contactPersonId`.
     * @return array<string, mixed>
     */
    public function deleteCounterpartyContactPerson(string $id, string $contactPersonId): array
    {
        $response = $this->operation(
            'deleteCounterpartyContactPerson',
            path: ['id' => $id, 'contactPersonId' => $contactPersonId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить файл контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/files/{fileId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/counterparty/{id}/files/{fileId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $fileId Path-параметр `fileId`.
     * @return array<string, mixed>
     */
    public function deleteCounterpartyFile(string $id, string $fileId): array
    {
        $response = $this->operation(
            'deleteCounterpartyFile',
            path: ['id' => $id, 'fileId' => $fileId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить событие контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/notes/{noteId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/counterparty/{id}/notes/{noteId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $noteId Path-параметр `noteId`.
     * @return array<string, mixed>
     */
    public function deleteCounterpartyNote(string $id, string $noteId): array
    {
        $response = $this->operation(
            'deleteCounterpartyNote',
            path: ['id' => $id, 'noteId' => $noteId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Получить список контрагентов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/counterparty` через Laravel transport.
     * 4. Возвращает ответ как `CounterpartyListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return CounterpartyListDto
     */
    public function getCounterparties(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\CounterpartyListDto
    {
        $response = $this->operation(
            'getCounterparties',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CounterpartyListDto::class, $response);
    }

    /**
     * Получить счёт контрагента по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/accounts/{accountId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/counterparty/{id}/accounts/{accountId}` через Laravel transport.
     * 4. Возвращает ответ как `AccountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $accountId Path-параметр `accountId`.
     * @return AccountDto
     */
    public function getCounterpartyAccountById(string $id, string $accountId): \PkmStudio\MoySkladClient\DTOs\Generated\AccountDto
    {
        $response = $this->operation(
            'getCounterpartyAccountById',
            path: ['id' => $id, 'accountId' => $accountId],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AccountDto::class, $response);
    }

    /**
     * Получить счета контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/accounts`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/counterparty/{id}/accounts` через Laravel transport.
     * 4. Возвращает ответ как `MetaListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return MetaListDto
     */
    public function getCounterpartyAccounts(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto
    {
        $response = $this->operation(
            'getCounterpartyAccounts',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto::class, $response);
    }

    /**
     * Получить контрагента по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/counterparty/{id}` через Laravel transport.
     * 4. Возвращает ответ как `CounterpartyDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CounterpartyDto
     */
    public function getCounterpartyById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CounterpartyDto
    {
        $response = $this->operation(
            'getCounterpartyById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CounterpartyDto::class, $response);
    }

    /**
     * Получить контактное лицо контрагента по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/contactpersons/{contactPersonId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/counterparty/{id}/contactpersons/{contactPersonId}` через Laravel transport.
     * 4. Возвращает ответ как `ContactPersonDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $contactPersonId Path-параметр `contactPersonId`.
     * @return ContactPersonDto
     */
    public function getCounterpartyContactPersonById(string $id, string $contactPersonId): \PkmStudio\MoySkladClient\DTOs\Generated\ContactPersonDto
    {
        $response = $this->operation(
            'getCounterpartyContactPersonById',
            path: ['id' => $id, 'contactPersonId' => $contactPersonId],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ContactPersonDto::class, $response);
    }

    /**
     * Получить контактные лица контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/contactpersons`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/counterparty/{id}/contactpersons` через Laravel transport.
     * 4. Возвращает ответ как `MetaListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return MetaListDto
     */
    public function getCounterpartyContactPersons(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto
    {
        $response = $this->operation(
            'getCounterpartyContactPersons',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto::class, $response);
    }

    /**
     * Получить файлы контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/files`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/counterparty/{id}/files` через Laravel transport.
     * 4. Возвращает ответ как `MetaListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return MetaListDto
     */
    public function getCounterpartyFiles(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto
    {
        $response = $this->operation(
            'getCounterpartyFiles',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto::class, $response);
    }

    /**
     * Получить метаданные контрагентов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/metadata`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/counterparty/metadata` через Laravel transport.
     * 4. Возвращает ответ как `CounterpartyMetadataDto`.
     *
     * @param string|null $expand Query-параметр `expand`.
     * @return CounterpartyMetadataDto
     */
    public function getCounterpartyMetadata(?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CounterpartyMetadataDto
    {
        $response = $this->operation(
            'getCounterpartyMetadata',
            path: [],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CounterpartyMetadataDto::class, $response);
    }

    /**
     * Получить событие контрагента по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/notes/{noteId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/counterparty/{id}/notes/{noteId}` через Laravel transport.
     * 4. Возвращает ответ как `NoteDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $noteId Path-параметр `noteId`.
     * @return NoteDto
     */
    public function getCounterpartyNoteById(string $id, string $noteId): \PkmStudio\MoySkladClient\DTOs\Generated\NoteDto
    {
        $response = $this->operation(
            'getCounterpartyNoteById',
            path: ['id' => $id, 'noteId' => $noteId],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\NoteDto::class, $response);
    }

    /**
     * Получить события контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/notes`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/counterparty/{id}/notes` через Laravel transport.
     * 4. Возвращает ответ как `MetaListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return MetaListDto
     */
    public function getCounterpartyNotes(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto
    {
        $response = $this->operation(
            'getCounterpartyNotes',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto::class, $response);
    }

    /**
     * Обновить контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/counterparty/{id}` через Laravel transport.
     * 5. Возвращает ответ как `CounterpartyDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Counterparty`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CounterpartyDto
     */
    public function updateCounterparty(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CounterpartyDto
    {
        $response = $this->operation(
            'updateCounterparty',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CounterpartyDto::class, $response);
    }

    /**
     * Обновить счёт контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/accounts/{accountId}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/counterparty/{id}/accounts/{accountId}` через Laravel transport.
     * 5. Возвращает ответ как `AccountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $accountId Path-параметр `accountId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Account`.
     * @return AccountDto
     */
    public function updateCounterpartyAccount(string $id, string $accountId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AccountDto
    {
        $response = $this->operation(
            'updateCounterpartyAccount',
            path: ['id' => $id, 'accountId' => $accountId],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AccountDto::class, $response);
    }

    /**
     * Обновить контактное лицо контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/contactpersons/{contactPersonId}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/counterparty/{id}/contactpersons/{contactPersonId}` через Laravel transport.
     * 5. Возвращает ответ как `ContactPersonDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $contactPersonId Path-параметр `contactPersonId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ContactPerson`.
     * @return ContactPersonDto
     */
    public function updateCounterpartyContactPerson(string $id, string $contactPersonId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\ContactPersonDto
    {
        $response = $this->operation(
            'updateCounterpartyContactPerson',
            path: ['id' => $id, 'contactPersonId' => $contactPersonId],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ContactPersonDto::class, $response);
    }

    /**
     * Обновить событие контрагента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/counterparty/{id}/notes/{noteId}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/counterparty/{id}/notes/{noteId}` через Laravel transport.
     * 5. Возвращает ответ как `NoteDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $noteId Path-параметр `noteId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Note`.
     * @return NoteDto
     */
    public function updateCounterpartyNote(string $id, string $noteId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\NoteDto
    {
        $response = $this->operation(
            'updateCounterpartyNote',
            path: ['id' => $id, 'noteId' => $noteId],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\NoteDto::class, $response);
    }

}
