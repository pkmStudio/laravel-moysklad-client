<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `RetailShifts` из Remap 1.2.
 */
final readonly class RetailShiftsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Розничную смену.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailshift` через Laravel transport.
     * 5. Возвращает ответ как `RetailShiftDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailShift`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailShiftDto
     */
    public function createRetailShift(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailShiftDto
    {
        $response = $this->operation(
            'createRetailShift',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailShiftDto::class, $response);
    }

    /**
     * Массовое создание и обновление Розничных смен.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailshift/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailShift`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createRetailShiftBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createRetailShiftBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Создать доп. поле Розничной смены.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailshift/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createRetailShiftMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createRetailShiftMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Удалить Розничную смену.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retailshift/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailShift(string $id): array
    {
        $response = $this->operation(
            'deleteRetailShift',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление Розничных смен.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/retailshift/delete` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailShift`.
     * @return array<string, mixed>
     */
    public function deleteRetailShiftBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'deleteRetailShiftBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить отдельное доп. поле Розничной смены.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/retailshift/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteRetailShiftMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteRetailShiftMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Получить Розничную смену.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/retailshift/{id}` через Laravel transport.
     * 4. Возвращает ответ как `RetailShiftDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailShiftDto
     */
    public function getRetailShiftById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailShiftDto
    {
        $response = $this->operation(
            'getRetailShiftById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailShiftDto::class, $response);
    }

    /**
     * Метаданные Розничных смен.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retailshift/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @return DocumentMetadataDto
     */
    public function getRetailShiftMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getRetailShiftMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля Розничной смены.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/retailshift/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getRetailShiftMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getRetailShiftMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле Розничной смены.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/retailshift/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getRetailShiftMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getRetailShiftMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Получить список Розничных смен.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`.
     * 3. Выполняет `GET entity/retailshift` через Laravel transport.
     * 4. Возвращает ответ как `RetailShiftListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailShiftListDto
     */
    public function getRetailShifts(int $limit = 1000, int $offset = 0, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailShiftListDto
    {
        $response = $this->operation(
            'getRetailShifts',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailShiftListDto::class, $response);
    }

    /**
     * Изменить Розничную смену.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retailshift/{id}` через Laravel transport.
     * 5. Возвращает ответ как `RetailShiftDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `RetailShift`.
     * @param string|null $expand Query-параметр `expand`.
     * @return RetailShiftDto
     */
    public function updateRetailShift(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\RetailShiftDto
    {
        $response = $this->operation(
            'updateRetailShift',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\RetailShiftDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле Розничной смены.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/retailshift/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/retailshift/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateRetailShiftMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateRetailShiftMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

}
