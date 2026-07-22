<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `ProcessingProcesses` из Remap 1.2.
 */
final readonly class ProcessingProcessesEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Техпроцесс.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingprocess` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingProcessDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingProcess`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingProcessDto
     */
    public function createProcessingProcess(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessDto
    {
        $response = $this->operation(
            'createProcessingProcess',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessDto::class, $response);
    }

    /**
     * Создать и обновить позицию Техпроцесса.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess/{id}/positions`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingprocess/{id}/positions` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingProcessPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingProcessPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingProcessPositionDto
     */
    public function createProcessingProcessPosition(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessPositionDto
    {
        $response = $this->operation(
            'createProcessingProcessPosition',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessPositionDto::class, $response);
    }

    /**
     * Массовое создание и обновление позиций Техпроцесса.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess/{id}/positions/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingprocess/{id}/positions/batch` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingProcessPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return array<string, mixed>
     */
    public function createProcessingProcessPositions(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): array
    {
        $response = $this->operation(
            'createProcessingProcessPositions',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $response;
    }

    /**
     * Создать или изменить Техпроцессы.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess/batch`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingprocess/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingProcess`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BatchResponseEntityDto
     */
    public function createProcessingProcessesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createProcessingProcessesBatch',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить Техпроцесс.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingprocess/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteProcessingProcess(string $id): array
    {
        $response = $this->operation(
            'deleteProcessingProcess',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить позицию Техпроцесса.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess/{id}/positions/{positionId}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingprocess/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @return array<string, mixed>
     */
    public function deleteProcessingProcessPosition(string $id, string $positionId): array
    {
        $response = $this->operation(
            'deleteProcessingProcessPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление позиций Техпроцесса.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess/{id}/positions/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingprocess/{id}/positions/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingProcessPosition`.
     * @return DeleteRowResultDto
     */
    public function deleteProcessingProcessPositionsBatch(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteProcessingProcessPositionsBatch',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Удалить Техпроцессы.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingprocess/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingProcess`.
     * @return DeleteRowResultDto
     */
    public function deleteProcessingProcessesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteProcessingProcessesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить Техпроцесс по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/processingprocess/{id}` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingProcessDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingProcessDto
     */
    public function getProcessingProcessById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessDto
    {
        $response = $this->operation(
            'getProcessingProcessById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessDto::class, $response);
    }

    /**
     * Получить позицию Техпроцесса.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/processingprocess/{id}/positions/{positionId}` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingProcessPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingProcessPositionDto
     */
    public function getProcessingProcessPositionById(string $id, string $positionId, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessPositionDto
    {
        $response = $this->operation(
            'getProcessingProcessPositionById',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessPositionDto::class, $response);
    }

    /**
     * Получить позиции Техпроцесса.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess/{id}/positions`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`.
     * 3. Выполняет `GET entity/processingprocess/{id}/positions` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingProcessPositionListDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingProcessPositionListDto
     */
    public function getProcessingProcessPositions(string $id, int $limit = 1000, int $offset = 0, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessPositionListDto
    {
        $response = $this->operation(
            'getProcessingProcessPositions',
            path: ['id' => $id],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessPositionListDto::class, $response);
    }

    /**
     * Получить список Техпроцессов.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess`.
     * 2. собирает query-параметры: `limit`, `offset`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/processingprocess` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingProcessListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return ProcessingProcessListDto
     */
    public function getProcessingProcesses(int $limit = 1000, int $offset = 0, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessListDto
    {
        $response = $this->operation(
            'getProcessingProcesses',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessListDto::class, $response);
    }

    /**
     * Обновить Техпроцесс.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingprocess/{id}` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingProcessDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingProcess`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingProcessDto
     */
    public function updateProcessingProcess(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessDto
    {
        $response = $this->operation(
            'updateProcessingProcess',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessDto::class, $response);
    }

    /**
     * Изменить позицию Техпроцесса.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingprocess/{id}/positions/{positionId}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingprocess/{id}/positions/{positionId}` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingProcessPositionDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string $positionId Path-параметр `positionId`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingProcessPosition`.
     * @param string|null $expand Query-параметр `expand`.
     * @return ProcessingProcessPositionDto
     */
    public function updateProcessingProcessPosition(string $id, string $positionId, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessPositionDto
    {
        $response = $this->operation(
            'updateProcessingProcessPosition',
            path: ['id' => $id, 'positionId' => $positionId],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingProcessPositionDto::class, $response);
    }

}
