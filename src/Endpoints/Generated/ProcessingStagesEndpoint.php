<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `ProcessingStages` из Remap 1.2.
 */
final readonly class ProcessingStagesEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Этап производства.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingstage`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingstage` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingStageDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingStage`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingStageDto
     */
    public function createProcessingStage(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingStageDto
    {
        $response = $this->operation(
            'createProcessingStage',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingStageDto::class, $response);
    }

    /**
     * Создать или изменить Этапы производства.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingstage/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingstage/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingStage`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createProcessingStagesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createProcessingStagesBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить Этап производства.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingstage/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingstage/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteProcessingStage(string $id): array
    {
        $response = $this->operation(
            'deleteProcessingStage',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить Этапы производства.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingstage/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingstage/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingStage`.
     * @return DeleteRowResultDto
     */
    public function deleteProcessingStagesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteProcessingStagesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить Этап производства по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingstage/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/processingstage/{id}` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingStageDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingStageDto
     */
    public function getProcessingStageById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingStageDto
    {
        $response = $this->operation(
            'getProcessingStageById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingStageDto::class, $response);
    }

    /**
     * Получить список Этапов производства.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingstage`.
     * 2. собирает query-параметры: `limit`, `offset`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/processingstage` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingStageListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return ProcessingStageListDto
     */
    public function getProcessingStages(int $limit = 1000, int $offset = 0, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingStageListDto
    {
        $response = $this->operation(
            'getProcessingStages',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingStageListDto::class, $response);
    }

    /**
     * Обновить Этап производства.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingstage/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingstage/{id}` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingStageDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingStage`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingStageDto
     */
    public function updateProcessingStage(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingStageDto
    {
        $response = $this->operation(
            'updateProcessingStage',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingStageDto::class, $response);
    }

}
