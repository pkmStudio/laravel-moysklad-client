<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `InvoiceOuts` из Remap 1.2.
 */
final readonly class InvoiceOutsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Добавить файлы к Счету покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}/files`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/invoiceout/{id}/files` через Laravel transport.
     * 5. Возвращает ответ как `FileDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `FileUpload`.
     * @return FileDto
     */
    public function addInvoiceOutFiles(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\FileDto
    {
        $response = $this->operation(
            'addInvoiceOutFiles',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FileDto::class, $response);
    }

    /**
     * Создать Счет покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/invoiceout` через Laravel transport.
     * 5. Возвращает ответ как `InvoiceOutDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `InvoiceOut`.
     * @param string|null $expand Query-параметр `expand`.
     * @return InvoiceOutDto
     */
    public function createInvoiceOut(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutDto
    {
        $response = $this->operation(
            'createInvoiceOut',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutDto::class, $response);
    }

    /**
     * Массовое создание и обновление Счетов покупателям.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/invoiceout/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `InvoiceOut`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createInvoiceOutBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createInvoiceOutBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Создать Доп. поле InvoiceOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/invoiceout/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createInvoiceOutMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createInvoiceOutMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать позицию Счета покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}/positions`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/invoiceout/{id}/positions` через Laravel transport.
     * 5. Возвращает ответ как `InvoiceOutPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `InvoiceOutPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return InvoiceOutPositionDto
     */
    public function createInvoiceOutPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutPositionDto
    {
        $response = $this->operation(
            'createInvoiceOutPositions',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutPositionDto::class, $response);
    }

    /**
     * Создать позиции Счета покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}/positions/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/invoiceout/{id}/positions/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `InvoiceOutPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createInvoiceOutPositionsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createInvoiceOutPositionsBatch',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить Счет покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/invoiceout/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteInvoiceOut(string $id): array
    {
        $response = $this->operation(
            'deleteInvoiceOut',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление Счетов покупателям.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/invoiceout/delete` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `InvoiceOut`.
     * @return array<string, mixed>
     */
    public function deleteInvoiceOutBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'deleteInvoiceOutBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить файл Счета покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}/files/{fileId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/invoiceout/{id}/files/{fileId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $fileId Path-параметр `fileId`.
     * @return array<string, mixed>
     */
    public function deleteInvoiceOutFile(string $id, string $fileId): array
    {
        $response = $this->operation(
            'deleteInvoiceOutFile',
            path: ['id' => $id, 'fileId' => $fileId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельное доп. поле InvoiceOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/invoiceout/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteInvoiceOutMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteInvoiceOutMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус InvoiceOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/invoiceout/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteInvoiceOutMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteInvoiceOutMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить позицию Счета покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `DELETE entity/invoiceout/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function deleteInvoiceOutPosition(string $id, string $positionId, ?string $expand = null): array
    {
        $response = $this->operation(
            'deleteInvoiceOutPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление позиций Счета покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}/positions/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/invoiceout/{id}/positions/delete` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `InvoiceOutPosition`.
     * @return array<string, mixed>
     */
    public function deleteInvoiceOutPositionsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'deleteInvoiceOutPositionsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Получить Счет покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/invoiceout/{id}` через Laravel transport.
     * 4. Возвращает ответ как `InvoiceOutDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return InvoiceOutDto
     */
    public function getInvoiceOutById(string $id, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutDto
    {
        $response = $this->operation(
            'getInvoiceOutById',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutDto::class, $response);
    }

    /**
     * Получить файл Счета покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}/files/{fileId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/invoiceout/{id}/files/{fileId}` через Laravel transport.
     * 4. Возвращает ответ как `FileDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $fileId Path-параметр `fileId`.
     * @return FileDto
     */
    public function getInvoiceOutFile(string $id, string $fileId): \PkmStudio\MoySkladClient\DTOs\Generated\FileDto
    {
        $response = $this->operation(
            'getInvoiceOutFile',
            path: ['id' => $id, 'fileId' => $fileId],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FileDto::class, $response);
    }

    /**
     * Получить файлы Счета покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}/files`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/invoiceout/{id}/files` через Laravel transport.
     * 4. Возвращает ответ как `MetaListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return MetaListDto
     */
    public function getInvoiceOutFiles(string $id, int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto
    {
        $response = $this->operation(
            'getInvoiceOutFiles',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetaListDto::class, $response);
    }

    /**
     * Получить список Счетов покупателям.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `expand`, `fields`.
     * 3. Выполняет `GET entity/invoiceout` через Laravel transport.
     * 4. Возвращает ответ как `InvoiceOutListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return InvoiceOutListDto
     */
    public function getInvoiceOutList(int $limit = 1000, int $offset = 0, ?string $search = null, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutListDto
    {
        $response = $this->operation(
            'getInvoiceOutList',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutListDto::class, $response);
    }

    /**
     * Метаданные Счетов покупателям.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/invoiceout/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @return DocumentMetadataDto
     */
    public function getInvoiceOutMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getInvoiceOutMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля InvoiceOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/invoiceout/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getInvoiceOutMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getInvoiceOutMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле InvoiceOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/invoiceout/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getInvoiceOutMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getInvoiceOutMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Отдельный статус InvoiceOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/invoiceout/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getInvoiceOutMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getInvoiceOutMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Получить позицию Счета покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Выполняет `GET entity/invoiceout/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `InvoiceOutPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return InvoiceOutPositionDto
     */
    public function getInvoiceOutPositionById(string $id, string $positionId, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutPositionDto
    {
        $response = $this->operation(
            'getInvoiceOutPositionById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutPositionDto::class, $response);
    }

    /**
     * Получить позиции Счета покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}/positions`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`, `fields`.
     * 3. Выполняет `GET entity/invoiceout/{id}/positions` через Laravel transport.
     * 4. Возвращает ответ как `InvoiceOutPositionListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return InvoiceOutPositionListDto
     */
    public function getInvoiceOutPositions(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutPositionListDto
    {
        $response = $this->operation(
            'getInvoiceOutPositions',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand, 'fields' => $fields],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutPositionListDto::class, $response);
    }

    /**
     * Шаблон Счета покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/new`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/invoiceout/new` через Laravel transport.
     * 5. Возвращает ответ как `InvoiceOutDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `payload`.
     * @return InvoiceOutDto
     */
    public function getInvoiceOutTemplate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutDto
    {
        $response = $this->operation(
            'getInvoiceOutTemplate',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutDto::class, $response);
    }

    /**
     * Изменить Счет покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/invoiceout/{id}` через Laravel transport.
     * 5. Возвращает ответ как `InvoiceOutDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `InvoiceOut`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return InvoiceOutDto
     */
    public function updateInvoiceOut(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutDto
    {
        $response = $this->operation(
            'updateInvoiceOut',
            path: ['id' => $id],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле InvoiceOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/invoiceout/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateInvoiceOutMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateInvoiceOutMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус InvoiceOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/invoiceout/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateInvoiceOutMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateInvoiceOutMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Изменить позицию Счета покупателю.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/invoiceout/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`, `fields`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/invoiceout/{id}/positions/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `InvoiceOutPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `InvoiceOutPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $fields Query-параметр `fields`.
     * @return InvoiceOutPositionDto
     */
    public function updateInvoiceOutPosition(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null, ?string $fields = null): \PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutPositionDto
    {
        $response = $this->operation(
            'updateInvoiceOutPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand, 'fields' => $fields],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\InvoiceOutPositionDto::class, $response);
    }

}
