<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `CashOuts` из Remap 1.2.
 */
final readonly class CashOutsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/cashout` через Laravel transport.
     * 5. Возвращает ответ как `CashOutDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CashOut`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CashOutDto
     */
    public function createCashOut(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CashOutDto
    {
        $response = $this->operation(
            'createCashOut',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CashOutDto::class, $response);
    }

    /**
     * Массовое создание и обновление CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/cashout/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CashOut`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createCashOutBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createCashOutBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать доп. поле CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/cashout/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createCashOutMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createCashOutMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать статус CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/metadata/states`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/cashout/metadata/states` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function createCashOutMetadataState(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'createCashOutMetadataState',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Массовое создание и обновление статусов CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/metadata/states/batch`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/cashout/metadata/states/batch` через Laravel transport.
     * 5. Возвращает ответ как `StateRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateRowResultDto
     */
    public function createCashOutMetadataStatesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto
    {
        $response = $this->operation(
            'createCashOutMetadataStatesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto::class, $response);
    }

    /**
     * Удалить CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/cashout/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCashOut(string $id): array
    {
        $response = $this->operation(
            'deleteCashOut',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/cashout/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CashOut`.
     * @return DeleteRowResultDto
     */
    public function deleteCashOutBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteCashOutBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить отдельное доп. поле CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/cashout/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCashOutMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteCashOutMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/cashout/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCashOutMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteCashOutMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Получить CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/cashout/{id}` через Laravel transport.
     * 4. Возвращает ответ как `CashOutDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CashOutDto
     */
    public function getCashOutById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CashOutDto
    {
        $response = $this->operation(
            'getCashOutById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CashOutDto::class, $response);
    }

    /**
     * Получить список CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `expand`.
     * 3. Выполняет `GET entity/cashout` через Laravel transport.
     * 4. Возвращает ответ как `CashOutListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CashOutListDto
     */
    public function getCashOutList(int $limit = 1000, int $offset = 0, ?string $search = null, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CashOutListDto
    {
        $response = $this->operation(
            'getCashOutList',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CashOutListDto::class, $response);
    }

    /**
     * Метаданные CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/cashout/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @return DocumentMetadataDto
     */
    public function getCashOutMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getCashOutMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/cashout/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getCashOutMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getCashOutMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/cashout/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getCashOutMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getCashOutMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Отдельный статус CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/cashout/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getCashOutMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getCashOutMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Шаблон CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/new`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/cashout/new` через Laravel transport.
     * 5. Возвращает ответ как `CashOutDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `payload`.
     * @return CashOutDto
     */
    public function getCashOutTemplate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\CashOutDto
    {
        $response = $this->operation(
            'getCashOutTemplate',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CashOutDto::class, $response);
    }

    /**
     * Изменить CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/cashout/{id}` через Laravel transport.
     * 5. Возвращает ответ как `CashOutDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CashOut`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CashOutDto
     */
    public function updateCashOut(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CashOutDto
    {
        $response = $this->operation(
            'updateCashOut',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CashOutDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/cashout/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateCashOutMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateCashOutMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус CashOut.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/cashout/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/cashout/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateCashOutMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateCashOutMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

}
