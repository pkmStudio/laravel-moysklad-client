<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\Contracts\ProcessingProcessesApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\DTOs\ProcessingProcessDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\DTOs\ProcessingProcessListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\DTOs\ProcessingProcessPositionDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingProcesses\DTOs\ProcessingProcessPositionListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ProcessingProcessesApi implements ProcessingProcessesApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список техпроцессов.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/processingprocess` через Laravel transport.
     * 3. Возвращает ответ как `ProcessingProcessListDto`.
     */
    public function getProcessingProcesses(
        int $limit = 1000,
        int $offset = 0,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ProcessingProcessListDto {
        return ProcessingProcessListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingProcess->endpoint(),
            $this->query(compact('limit', 'offset', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает техпроцесс.
     *
     * Шаги:
     * 1. Принимает `ProcessingProcessDto` с названием и позициями.
     * 2. Выполняет `POST entity/processingprocess`.
     * 3. Возвращает созданный техпроцесс как `ProcessingProcessDto`.
     */
    public function createProcessingProcess(ProcessingProcessDto $process, ?string $expand = null): ProcessingProcessDto
    {
        return ProcessingProcessDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::ProcessingProcess->endpoint(),
            $process,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет техпроцессы пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `ProcessingProcessDto`.
     * 2. Выполняет `POST entity/processingprocess/batch`.
     * 3. Возвращает результат как коллекцию `ProcessingProcessDto`.
     *
     * @param MoySkladDtoCollection<ProcessingProcessDto> $processes
     * @return MoySkladDtoCollection<ProcessingProcessDto>
     */
    public function createProcessingProcessesBatch(MoySkladDtoCollection $processes, ?string $expand = null): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(ProcessingProcessDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ProcessingProcess->endpoint().'/batch',
            $processes,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает техпроцесс по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingprocess/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `ProcessingProcessDto`.
     */
    public function getProcessingProcessById(string $id, ?string $expand = null): ProcessingProcessDto
    {
        return ProcessingProcessDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingProcess->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет техпроцесс по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingprocess/{id}`.
     * 2. Сериализует `ProcessingProcessDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `ProcessingProcessDto`.
     */
    public function updateProcessingProcess(string $id, ProcessingProcessDto $process, ?string $expand = null): ProcessingProcessDto
    {
        return ProcessingProcessDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::ProcessingProcess->endpoint()."/{$id}",
            $process,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет техпроцесс по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingprocess/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProcessingProcess(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::ProcessingProcess->endpoint()."/{$id}"));
    }

    /**
     * Удаляет техпроцессы пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых техпроцессов.
     * 2. Выполняет `POST entity/processingprocess/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<ProcessingProcessDto> $processes
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingProcessesBatch(MoySkladDtoCollection $processes): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ProcessingProcess->endpoint().'/delete',
            $processes,
        ))->array());
    }

    /**
     * Получает позиции техпроцесса.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingprocess/{id}/positions`.
     * 2. Передает параметры пагинации и `expand`.
     * 3. Возвращает список позиций как `ProcessingProcessPositionListDto`.
     */
    public function getProcessingProcessPositions(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
    ): ProcessingProcessPositionListDto {
        return ProcessingProcessPositionListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingProcess->endpoint()."/{$id}/positions",
            $this->query(['limit' => $limit, 'offset' => $offset, 'expand' => $expand]),
        ))->array());
    }

    /**
     * Создает позицию техпроцесса.
     *
     * Шаги:
     * 1. Принимает `ProcessingProcessPositionDto`.
     * 2. Выполняет `POST entity/processingprocess/{id}/positions`.
     * 3. Возвращает созданную позицию как `ProcessingProcessPositionDto`.
     */
    public function createProcessingProcessPosition(
        string $id,
        ProcessingProcessPositionDto $position,
        ?string $expand = null,
    ): ProcessingProcessPositionDto {
        return ProcessingProcessPositionDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::ProcessingProcess->endpoint()."/{$id}/positions",
            $position,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет позиции техпроцесса пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `ProcessingProcessPositionDto`.
     * 2. Выполняет `POST entity/processingprocess/{id}/positions/batch`.
     * 3. Возвращает результат как коллекцию `ProcessingProcessPositionDto`.
     *
     * @param MoySkladDtoCollection<ProcessingProcessPositionDto> $positions
     * @return MoySkladDtoCollection<ProcessingProcessPositionDto>
     */
    public function createProcessingProcessPositions(
        string $id,
        MoySkladDtoCollection $positions,
        ?string $expand = null,
    ): MoySkladDtoCollection {
        return MoySkladDtoCollection::fromBatchRows(ProcessingProcessPositionDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ProcessingProcess->endpoint()."/{$id}/positions/batch",
            $positions,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает позицию техпроцесса по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$positionId` в URI позиции.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает позицию как `ProcessingProcessPositionDto`.
     */
    public function getProcessingProcessPositionById(string $id, string $positionId, ?string $expand = null): ProcessingProcessPositionDto
    {
        return ProcessingProcessPositionDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingProcess->endpoint()."/{$id}/positions/{$positionId}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет позицию техпроцесса.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$positionId` в URI позиции.
     * 2. Сериализует `ProcessingProcessPositionDto`.
     * 3. Возвращает обновленную позицию как `ProcessingProcessPositionDto`.
     */
    public function updateProcessingProcessPosition(
        string $id,
        string $positionId,
        ProcessingProcessPositionDto $position,
        ?string $expand = null,
    ): ProcessingProcessPositionDto {
        return ProcessingProcessPositionDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::ProcessingProcess->endpoint()."/{$id}/positions/{$positionId}",
            $position,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет позицию техпроцесса.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$positionId` в URI позиции.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProcessingProcessPosition(string $id, string $positionId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::ProcessingProcess->endpoint()."/{$id}/positions/{$positionId}",
        ));
    }

    /**
     * Удаляет позиции техпроцесса пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию позиций или meta-ссылок удаляемых позиций.
     * 2. Выполняет `POST entity/processingprocess/{id}/positions/delete`.
     * 3. Возвращает результат удаления как коллекцию `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<ProcessingProcessPositionDto> $positions
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingProcessPositionsBatch(string $id, MoySkladDtoCollection $positions): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ProcessingProcess->endpoint()."/{$id}/positions/delete",
            $positions,
        ))->array());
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
