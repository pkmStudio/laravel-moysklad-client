<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `ProcessingPlans` из Remap 1.2.
 */
final readonly class ProcessingPlansEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Техкарту.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingplan` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingPlanDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlan`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanDto
     */
    public function createProcessingPlan(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanDto
    {
        $response = $this->operation(
            'createProcessingPlan',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanDto::class, $response);
    }

    /**
     * Создать или изменить Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingplan/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlan`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createProcessingPlanBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createProcessingPlanBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Создать материал Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/materials`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingplan/{id}/materials` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingPlanMaterialDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlanMaterial`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanMaterialDto
     */
    public function createProcessingPlanMaterials(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanMaterialDto
    {
        $response = $this->operation(
            'createProcessingPlanMaterials',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanMaterialDto::class, $response);
    }

    /**
     * Создать Доп. поле ProcessingPlan.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/metadata/attributes`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingplan/metadata/attributes` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function createProcessingPlanMetadataAttribute(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'createProcessingPlanMetadataAttribute',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Создать продукт Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/products`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingplan/{id}/products` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingPlanProductDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlanProduct`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanProductDto
     */
    public function createProcessingPlanProducts(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanProductDto
    {
        $response = $this->operation(
            'createProcessingPlanProducts',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanProductDto::class, $response);
    }

    /**
     * Удалить Техкарту.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingplan/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteProcessingPlan(string $id): array
    {
        $response = $this->operation(
            'deleteProcessingPlan',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить материал Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/materials/{positionId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingplan/{id}/materials/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @return array<string, mixed>
     */
    public function deleteProcessingPlanMaterial(string $id, string $positionId): array
    {
        $response = $this->operation(
            'deleteProcessingPlanMaterial',
            path: ['id' => $id, 'positionId' => $positionId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление материалов Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/materials/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingplan/{id}/materials/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlanMaterial`.
     * @return DeleteRowResultDto
     */
    public function deleteProcessingPlanMaterialsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteProcessingPlanMaterialsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить отдельное доп. поле ProcessingPlan.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingplan/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteProcessingPlanMetadataAttributeById(string $id): array
    {
        $response = $this->operation(
            'deleteProcessingPlanMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить продукт Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/products/{positionId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingplan/{id}/products/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @return array<string, mixed>
     */
    public function deleteProcessingPlanProduct(string $id, string $positionId): array
    {
        $response = $this->operation(
            'deleteProcessingPlanProduct',
            path: ['id' => $id, 'positionId' => $positionId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление продуктов Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/products/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingplan/{id}/products/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlanProduct`.
     * @return DeleteRowResultDto
     */
    public function deleteProcessingPlanProductsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteProcessingPlanProductsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Массовое удаление Техкарт.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingplan/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlan`.
     * @return DeleteRowResultDto
     */
    public function deleteProcessingPlansBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteProcessingPlansBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить Техкарту.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/processingplan/{id}` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingPlanDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanDto
     */
    public function getProcessingPlanById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanDto
    {
        $response = $this->operation(
            'getProcessingPlanById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanDto::class, $response);
    }

    /**
     * Получить материал Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/materials/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/processingplan/{id}/materials/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingPlanMaterialDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanMaterialDto
     */
    public function getProcessingPlanMaterialById(string $id, string $positionId, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanMaterialDto
    {
        $response = $this->operation(
            'getProcessingPlanMaterialById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanMaterialDto::class, $response);
    }

    /**
     * Получить материалы Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/materials`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`.
     * 3. Выполняет `GET entity/processingplan/{id}/materials` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingPlanMaterialListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanMaterialListDto
     */
    public function getProcessingPlanMaterials(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanMaterialListDto
    {
        $response = $this->operation(
            'getProcessingPlanMaterials',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanMaterialListDto::class, $response);
    }

    /**
     * Метаданные Складов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/metadata`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/processingplan/metadata` через Laravel transport.
     * 4. Возвращает ответ как `MetadataDto`.
     *
     * @param string|null $expand Query-параметр `expand`.
     * @return MetadataDto
     */
    public function getProcessingPlanMetadata(?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto
    {
        $response = $this->operation(
            'getProcessingPlanMetadata',
            path: [],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto::class, $response);
    }

    /**
     * Доп. поля ProcessingPlan.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/metadata/attributes`.
     * 2. собирает query-параметры: `offset`, `limit`.
     * 3. Выполняет `GET entity/processingplan/metadata/attributes` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param int $offset Query-параметр `offset`.
     * @param int $limit Query-параметр `limit`.
     * @return AttributeMetaInfoListDto
     */
    public function getProcessingPlanMetadataAttribute(int $offset = 0, int $limit = 1000): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getProcessingPlanMetadataAttribute',
            path: [],
            query: ['offset' => $offset, 'limit' => $limit],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Отдельное доп. поле Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/processingplan/metadata/attributes/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AttributeMetaInfoListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AttributeMetaInfoListDto
     */
    public function getProcessingPlanMetadataAttributeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto
    {
        $response = $this->operation(
            'getProcessingPlanMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoListDto::class, $response);
    }

    /**
     * Получить продукт Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/products/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/processingplan/{id}/products/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingPlanProductDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanProductDto
     */
    public function getProcessingPlanProductById(string $id, string $positionId, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanProductDto
    {
        $response = $this->operation(
            'getProcessingPlanProductById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanProductDto::class, $response);
    }

    /**
     * Получить продукты Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/products`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`.
     * 3. Выполняет `GET entity/processingplan/{id}/products` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingPlanProductListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanProductListDto
     */
    public function getProcessingPlanProducts(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanProductListDto
    {
        $response = $this->operation(
            'getProcessingPlanProducts',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanProductListDto::class, $response);
    }

    /**
     * Получить отдельный этап Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/stages/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/processingplan/{id}/stages/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingPlanStageDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanStageDto
     */
    public function getProcessingPlanStageById(string $id, string $positionId, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanStageDto
    {
        $response = $this->operation(
            'getProcessingPlanStageById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanStageDto::class, $response);
    }

    /**
     * Получить этапы Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/stages`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`.
     * 3. Выполняет `GET entity/processingplan/{id}/stages` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingPlanStageListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanStageListDto
     */
    public function getProcessingPlanStages(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanStageListDto
    {
        $response = $this->operation(
            'getProcessingPlanStages',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanStageListDto::class, $response);
    }

    /**
     * Получить список Техкарт.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/processingplan` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingPlanListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return ProcessingPlanListDto
     */
    public function getProcessingPlans(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanListDto
    {
        $response = $this->operation(
            'getProcessingPlans',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanListDto::class, $response);
    }

    /**
     * Изменить Техкарту.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingplan/{id}` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingPlanDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlan`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanDto
     */
    public function updateProcessingPlan(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanDto
    {
        $response = $this->operation(
            'updateProcessingPlan',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanDto::class, $response);
    }

    /**
     * Изменить материал Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/materials/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingplan/{id}/materials/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingPlanMaterialDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlanMaterial`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanMaterialDto
     */
    public function updateProcessingPlanMaterial(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanMaterialDto
    {
        $response = $this->operation(
            'updateProcessingPlanMaterial',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanMaterialDto::class, $response);
    }

    /**
     * Обновить отдельное доп. поле ProcessingPlan.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/metadata/attributes/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingplan/metadata/attributes/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AttributeMetaInfoDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AttributeMetaInfo`.
     * @return AttributeMetaInfoDto
     */
    public function updateProcessingPlanMetadataAttributeById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto
    {
        $response = $this->operation(
            'updateProcessingPlanMetadataAttributeById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AttributeMetaInfoDto::class, $response);
    }

    /**
     * Изменить продукт Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/products/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingplan/{id}/products/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingPlanProductDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlanProduct`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanProductDto
     */
    public function updateProcessingPlanProduct(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanProductDto
    {
        $response = $this->operation(
            'updateProcessingPlanProduct',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanProductDto::class, $response);
    }

    /**
     * Изменить отдельный этап Техкарты.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplan/{id}/stages/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingplan/{id}/stages/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingPlanStageDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlanStage`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingPlanStageDto
     */
    public function updateProcessingPlanStage(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanStageDto
    {
        $response = $this->operation(
            'updateProcessingPlanStage',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanStageDto::class, $response);
    }

}
