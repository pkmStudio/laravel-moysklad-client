<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders\Contracts\ProcessingPlanFoldersApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders\DTOs\ProcessingPlanFolderDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlanFolders\DTOs\ProcessingPlanFolderListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ProcessingPlanFoldersApi implements ProcessingPlanFoldersApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список групп техкарт.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit` и `offset`.
     * 2. Выполняет `GET entity/processingplanfolder` через Laravel transport.
     * 3. Возвращает ответ как `ProcessingPlanFolderListDto`.
     *
     * @return ProcessingPlanFolderListDto
     */
    public function getProcessingPlanFolders(int $limit = 1000, int $offset = 0): ProcessingPlanFolderListDto
    {
        return ProcessingPlanFolderListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlanFolder->endpoint(),
            $this->query(['limit' => $limit, 'offset' => $offset]),
        ))->array());
    }

    /**
     * Создает группу техкарт.
     *
     * Шаги:
     * 1. Принимает `ProcessingPlanFolderDto` с именем группы.
     * 2. Выполняет `POST entity/processingplanfolder`.
     * 3. Возвращает созданную группу как `ProcessingPlanFolderDto`.
     *
     * @return ProcessingPlanFolderDto
     */
    public function createProcessingPlanFolder(ProcessingPlanFolderDto $folder): ProcessingPlanFolderDto
    {
        return ProcessingPlanFolderDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::ProcessingPlanFolder->endpoint(),
            $folder,
        ))->array());
    }

    /**
     * Создает или обновляет группы техкарт пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `ProcessingPlanFolderDto`.
     * 2. Выполняет `POST entity/processingplanfolder/batch`.
     * 3. Возвращает результат как коллекцию `ProcessingPlanFolderDto`.
     *
     * @param MoySkladDtoCollection<ProcessingPlanFolderDto> $folders
     * @return MoySkladDtoCollection<ProcessingPlanFolderDto>
     */
    public function createProcessingPlanFoldersBatch(MoySkladDtoCollection $folders): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(ProcessingPlanFolderDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ProcessingPlanFolder->endpoint().'/batch',
            $folders,
        ))->array());
    }

    /**
     * Получает группу техкарт по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingplanfolder/{id}`.
     * 2. Выполняет GET-запрос.
     * 3. Возвращает ответ как `ProcessingPlanFolderDto`.
     *
     * @return ProcessingPlanFolderDto
     */
    public function getProcessingPlanFolderById(string $id): ProcessingPlanFolderDto
    {
        return ProcessingPlanFolderDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlanFolder->endpoint()."/{$id}",
        ))->array());
    }

    /**
     * Обновляет группу техкарт по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingplanfolder/{id}`.
     * 2. Сериализует `ProcessingPlanFolderDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `ProcessingPlanFolderDto`.
     *
     * @return ProcessingPlanFolderDto
     */
    public function updateProcessingPlanFolder(
        string $id,
        ProcessingPlanFolderDto $folder,
    ): ProcessingPlanFolderDto {
        return ProcessingPlanFolderDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::ProcessingPlanFolder->endpoint()."/{$id}",
            $folder,
        ))->array());
    }

    /**
     * Удаляет группу техкарт по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingplanfolder/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProcessingPlanFolder(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::ProcessingPlanFolder->endpoint()."/{$id}"));
    }

    /**
     * Удаляет группы техкарт пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых групп.
     * 2. Выполняет `POST entity/processingplanfolder/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<ProcessingPlanFolderDto> $folders
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingPlanFoldersBatch(MoySkladDtoCollection $folders): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ProcessingPlanFolder->endpoint().'/delete',
            $folders,
        ))->array());
    }

    /**
     * Получает metadata групп техкарт.
     *
     * Шаги:
     * 1. Выполняет `GET entity/processingplanfolder/metadata`.
     * 2. Гидратирует metadata справочника.
     * 3. Возвращает `MetadataDto`.
     */
    public function getProcessingPlanFolderMetadata(): MetadataDto
    {
        return MetadataDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlanFolder->endpoint().'/metadata',
        ))->array());
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    private function query(array $query): array
    {
        return array_filter($query, static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}
