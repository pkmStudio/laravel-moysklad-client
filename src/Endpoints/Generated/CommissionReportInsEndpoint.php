<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `CommissionReportIns` из Remap 1.2.
 */
final readonly class CommissionReportInsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/commissionreportin` через Laravel transport.
     * 5. Возвращает ответ как `CommissionReportInDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CommissionReportIn`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CommissionReportInDto
     */
    public function createCommissionReportIn(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInDto
    {
        $response = $this->operation(
            'createCommissionReportIn',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInDto::class, $response);
    }

    /**
     * Массовое создание и обновление CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/commissionreportin/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CommissionReportIn`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createCommissionReportInBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createCommissionReportInBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать доп. поле CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/commissionreportin/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createCommissionReportInMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createCommissionReportInMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать статус CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/metadata/states`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/commissionreportin/metadata/states` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function createCommissionReportInMetadataState(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'createCommissionReportInMetadataState',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Массовое создание и обновление статусов CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/metadata/states/batch`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/commissionreportin/metadata/states/batch` через Laravel transport.
     * 5. Возвращает ответ как `StateRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateRowResultDto
     */
    public function createCommissionReportInMetadataStatesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto
    {
        $response = $this->operation(
            'createCommissionReportInMetadataStatesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateRowResultDto::class, $response);
    }

    /**
     * Создать и обновить позицию Полученного отчета комиссионера.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/positions`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/commissionreportin/{id}/positions` через Laravel transport.
     * 5. Возвращает ответ как `CommissionReportInPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CommissionReportInPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CommissionReportInPositionDto
     */
    public function createCommissionReportInPosition(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInPositionDto
    {
        $response = $this->operation(
            'createCommissionReportInPosition',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInPositionDto::class, $response);
    }

    /**
     * Массовое создание и обновление позиций Полученного отчета комиссионера.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/positions/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/commissionreportin/{id}/positions/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CommissionReportInPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createCommissionReportInPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createCommissionReportInPositions',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Создать позиции возврата на склад комиссионера.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/returntocommissionerpositions`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/commissionreportin/{id}/returntocommissionerpositions` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CommissionReportInReturnedPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createCommissionReportInReturnedPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createCommissionReportInReturnedPositions',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Удалить CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/commissionreportin/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCommissionReportIn(string $id): array
    {
        $response = $this->operation(
            'deleteCommissionReportIn',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/commissionreportin/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CommissionReportIn`.
     * @return DeleteRowResultDto
     */
    public function deleteCommissionReportInBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteCommissionReportInBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить отдельное доп. поле CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/commissionreportin/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCommissionReportInMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteCommissionReportInMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить отдельный статус CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/commissionreportin/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteCommissionReportInMetadataStateById(string $id): array
    {
        $response = $this->operation(
            'deleteCommissionReportInMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить позицию CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `DELETE entity/commissionreportin/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function deleteCommissionReportInPosition(string $id, string $positionId, ?string $expand = null): array
    {
        $response = $this->operation(
            'deleteCommissionReportInPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление позиций CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/positions/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/commissionreportin/{id}/positions/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CommissionReportInPosition`.
     * @return DeleteRowResultDto
     */
    public function deleteCommissionReportInPositionsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteCommissionReportInPositionsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить позицию возврата на склад комиссионера.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `DELETE entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function deleteCommissionReportInReturnedPosition(string $id, string $positionId, ?string $expand = null): array
    {
        $response = $this->operation(
            'deleteCommissionReportInReturnedPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление позиций возврата на склад комиссионера.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/returntocommissionerpositions/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/commissionreportin/{id}/returntocommissionerpositions/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CommissionReportInReturnedPosition`.
     * @return DeleteRowResultDto
     */
    public function deleteCommissionReportInReturnedPositionsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteCommissionReportInReturnedPositionsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить CommissionReportIn по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/commissionreportin/{id}` через Laravel transport.
     * 4. Возвращает ответ как `CommissionReportInDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CommissionReportInDto
     */
    public function getCommissionReportInById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInDto
    {
        $response = $this->operation(
            'getCommissionReportInById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInDto::class, $response);
    }

    /**
     * Получить список CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `expand`.
     * 3. Выполняет `GET entity/commissionreportin` через Laravel transport.
     * 4. Возвращает ответ как `CommissionReportInListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CommissionReportInListDto
     */
    public function getCommissionReportInList(int $limit = 1000, int $offset = 0, ?string $search = null, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInListDto
    {
        $response = $this->operation(
            'getCommissionReportInList',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInListDto::class, $response);
    }

    /**
     * Метаданные CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/commissionreportin/metadata` через Laravel transport.
     * 4. Возвращает ответ как `DocumentMetadataDto`.
     *
     * @return DocumentMetadataDto
     */
    public function getCommissionReportInMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto
    {
        $response = $this->operation(
            'getCommissionReportInMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DocumentMetadataDto::class, $response);
    }

    /**
     * Доп. поля CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/commissionreportin/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getCommissionReportInMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getCommissionReportInMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/commissionreportin/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoDto
     */
    public function getCommissionReportInMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'getCommissionReportInMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Отдельный статус CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/commissionreportin/metadata/states/{id}` через Laravel transport.
     * 4. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return StateDto
     */
    public function getCommissionReportInMetadataStateById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'getCommissionReportInMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Получить позицию CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/commissionreportin/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `CommissionReportInPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CommissionReportInPositionDto
     */
    public function getCommissionReportInPositionById(string $id, string $positionId, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInPositionDto
    {
        $response = $this->operation(
            'getCommissionReportInPositionById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInPositionDto::class, $response);
    }

    /**
     * Получить позиции CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/positions`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`.
     * 3. Выполняет `GET entity/commissionreportin/{id}/positions` через Laravel transport.
     * 4. Возвращает ответ как `CommissionReportInPositionListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CommissionReportInPositionListDto
     */
    public function getCommissionReportInPositions(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInPositionListDto
    {
        $response = $this->operation(
            'getCommissionReportInPositions',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInPositionListDto::class, $response);
    }

    /**
     * Получить позицию возврата на склад комиссионера.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `CommissionReportInReturnedPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CommissionReportInReturnedPositionDto
     */
    public function getCommissionReportInReturnedPositionById(string $id, string $positionId, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInReturnedPositionDto
    {
        $response = $this->operation(
            'getCommissionReportInReturnedPositionById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInReturnedPositionDto::class, $response);
    }

    /**
     * Получить позиции возврата на склад комиссионера.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/returntocommissionerpositions`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`.
     * 3. Выполняет `GET entity/commissionreportin/{id}/returntocommissionerpositions` через Laravel transport.
     * 4. Возвращает ответ как `CommissionReportInReturnedPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CommissionReportInReturnedPositionDto
     */
    public function getCommissionReportInReturnedPositions(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInReturnedPositionDto
    {
        $response = $this->operation(
            'getCommissionReportInReturnedPositions',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInReturnedPositionDto::class, $response);
    }

    /**
     * Изменить CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/commissionreportin/{id}` через Laravel transport.
     * 5. Возвращает ответ как `CommissionReportInDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CommissionReportIn`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CommissionReportInDto
     */
    public function updateCommissionReportIn(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInDto
    {
        $response = $this->operation(
            'updateCommissionReportIn',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/commissionreportin/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateCommissionReportInMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateCommissionReportInMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Обновить отдельный статус CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/metadata/states/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/commissionreportin/metadata/states/{id}` через Laravel transport.
     * 5. Возвращает ответ как `StateDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `State`.
     * @return StateDto
     */
    public function updateCommissionReportInMetadataStateById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\StateDto
    {
        $response = $this->operation(
            'updateCommissionReportInMetadataStateById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\StateDto::class, $response);
    }

    /**
     * Изменить позицию CommissionReportIn.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/commissionreportin/{id}/positions/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `CommissionReportInPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CommissionReportInPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CommissionReportInPositionDto
     */
    public function updateCommissionReportInPosition(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInPositionDto
    {
        $response = $this->operation(
            'updateCommissionReportInPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInPositionDto::class, $response);
    }

    /**
     * Изменить позицию возврата на склад комиссионера.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/commissionreportin/{id}/returntocommissionerpositions/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `CommissionReportInReturnedPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `CommissionReportInReturnedPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return CommissionReportInReturnedPositionDto
     */
    public function updateCommissionReportInReturnedPosition(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInReturnedPositionDto
    {
        $response = $this->operation(
            'updateCommissionReportInReturnedPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\CommissionReportInReturnedPositionDto::class, $response);
    }

}
