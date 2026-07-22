<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `FactureIns` из Remap 1.2.
 */
final readonly class FactureInsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Счет-фактуру полученный.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/facturein` через Laravel transport.
     * 5. Возвращает ответ как `FactureInDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `FactureIn`.
     * @param string|null $expand Query-параметр `expand`.
     * @return FactureInDto
     */
    public function createFactureIn(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\FactureInDto
    {
        $response = $this->operation(
            'createFactureIn',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FactureInDto::class, $response);
    }

    /**
     * Создать доп. поле Счета-фактуры полученного.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/facturein/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createFactureInMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createFactureInMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать статус Счета-фактуры полученного.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/metadata/states`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/facturein/metadata/states` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function createFactureInMetadataState(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'createFactureInMetadataState',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Массовое создание и обновление статусов Счета-фактуры полученного.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/metadata/states/batch`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/facturein/metadata/states/batch` через Laravel transport.
     * 5. Возвращает ответ как `StateRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateRowResultDto
     */
    public function createFactureInMetadataStatesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto
    {
        $response = $this->operation(
            'createFactureInMetadataStatesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto::class, $response);
    }

    /**
     * Массовое создание и обновление Счетов-фактур полученных.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/facturein/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `FactureIn`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createFactureInsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createFactureInsBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить Счет-фактуру полученный.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/facturein/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteFactureIn(string $id): array
    {
        $response = $this->operation(
            'deleteFactureIn',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельное доп. поле Счета-фактуры полученного.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/facturein/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteFactureInMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteFactureInMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус Счета-фактуры полученного.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/facturein/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteFactureInMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteFactureInMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление Счетов-фактур полученных.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/facturein/delete` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `FactureIn`.
     * @return array<string, mixed>
     */
    public function deleteFactureInsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'deleteFactureInsBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Получить Счет-фактуру полученный.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/facturein/{id}` через Laravel transport.
     * 4. Возвращает ответ как `FactureInDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return FactureInDto
     */
    public function getFactureInById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\FactureInDto
    {
        $response = $this->operation(
            'getFactureInById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FactureInDto::class, $response);
    }

    /**
     * Метаданные Счетов-фактур полученных.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/metadata`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/facturein/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @param string|null $expand Query-параметр `expand`.
     * @return DocumentMetadataDto
     */
    public function getFactureInMetadata(?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getFactureInMetadata',
            path: [],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Отдельное доп. поле Счета-фактуры полученного.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/facturein/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getFactureInMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getFactureInMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Доп. поля Счетов-фактур полученных.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/facturein/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getFactureInMetadataAttributes(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getFactureInMetadataAttributes',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельный статус Счета-фактуры полученного.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/facturein/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getFactureInMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getFactureInMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Шаблон Счета-фактуры полученного.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/new`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/facturein/new` через Laravel transport.
     * 5. Возвращает ответ как `FactureInDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `payload`.
     * @return FactureInDto
     */
    public function getFactureInTemplate(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\FactureInDto
    {
        $response = $this->operation(
            'getFactureInTemplate',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FactureInDto::class, $response);
    }

    /**
     * Получить список Счетов-фактур полученных.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/facturein` через Laravel transport.
     * 4. Возвращает ответ как `FactureInListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return FactureInListDto
     */
    public function getFactureIns(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\FactureInListDto
    {
        $response = $this->operation(
            'getFactureIns',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FactureInListDto::class, $response);
    }

    /**
     * Изменить Счет-фактуру полученный.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/facturein/{id}` через Laravel transport.
     * 5. Возвращает ответ как `FactureInDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `FactureIn`.
     * @param string|null $expand Query-параметр `expand`.
     * @return FactureInDto
     */
    public function updateFactureIn(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\FactureInDto
    {
        $response = $this->operation(
            'updateFactureIn',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\FactureInDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле Счета-фактуры полученного.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/facturein/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateFactureInMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateFactureInMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус Счета-фактуры полученного.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/facturein/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/facturein/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateFactureInMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateFactureInMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

}
