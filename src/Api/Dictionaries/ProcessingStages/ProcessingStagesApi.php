<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\Contracts\ProcessingStagesApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\DTOs\ProcessingStageDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\DTOs\ProcessingStageListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ProcessingStagesApi implements ProcessingStagesApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список этапов производства.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/processingstage` через Laravel transport.
     * 3. Возвращает ответ как `ProcessingStageListDto`.
     */
    public function getProcessingStages(
        int $limit = 1000,
        int $offset = 0,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ProcessingStageListDto {
        return ProcessingStageListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingStage->endpoint(),
            $this->query(compact('limit', 'offset', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает этап производства.
     *
     * Шаги:
     * 1. Принимает `ProcessingStageDto` с названием этапа.
     * 2. Выполняет `POST entity/processingstage`.
     * 3. Возвращает созданный этап как `ProcessingStageDto`.
     */
    public function createProcessingStage(ProcessingStageDto $stage, ?string $expand = null): ProcessingStageDto
    {
        return ProcessingStageDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::ProcessingStage->endpoint(),
            $stage,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет этапы производства пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `ProcessingStageDto`.
     * 2. Выполняет `POST entity/processingstage/batch`.
     * 3. Возвращает результат как коллекцию `ProcessingStageDto`.
     *
     * @param MoySkladDtoCollection<ProcessingStageDto> $stages
     * @return MoySkladDtoCollection<ProcessingStageDto>
     */
    public function createProcessingStagesBatch(MoySkladDtoCollection $stages, ?string $expand = null): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(ProcessingStageDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ProcessingStage->endpoint().'/batch',
            $stages,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает этап производства по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingstage/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `ProcessingStageDto`.
     */
    public function getProcessingStageById(string $id, ?string $expand = null): ProcessingStageDto
    {
        return ProcessingStageDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingStage->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет этап производства по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingstage/{id}`.
     * 2. Сериализует `ProcessingStageDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `ProcessingStageDto`.
     */
    public function updateProcessingStage(string $id, ProcessingStageDto $stage, ?string $expand = null): ProcessingStageDto
    {
        return ProcessingStageDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::ProcessingStage->endpoint()."/{$id}",
            $stage,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет этап производства по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingstage/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProcessingStage(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::ProcessingStage->endpoint()."/{$id}"));
    }

    /**
     * Удаляет этапы производства пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых этапов.
     * 2. Выполняет `POST entity/processingstage/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<ProcessingStageDto> $stages
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingStagesBatch(MoySkladDtoCollection $stages): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ProcessingStage->endpoint().'/delete',
            $stages,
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
