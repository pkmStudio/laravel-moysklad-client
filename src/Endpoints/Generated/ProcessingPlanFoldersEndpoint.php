<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `ProcessingPlanFolders` из Remap 1.2.
 */
final readonly class ProcessingPlanFoldersEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать группу техкарт.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplanfolder`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingplanfolder` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingPlanFolderDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlanFolder`.
     * @return ProcessingPlanFolderDto
     */
    public function createProcessingPlanFolder(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanFolderDto
    {
        $response = $this->operation(
            'createProcessingPlanFolder',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanFolderDto::class, $response);
    }

    /**
     * Массовое создание и обновление групп техкарт.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplanfolder/batch`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingplanfolder/batch` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlanFolder`.
     * @return BatchResponseEntityDto
     */
    public function createProcessingPlanFoldersBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createProcessingPlanFoldersBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Удалить группу техкарт.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplanfolder/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/processingplanfolder/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteProcessingPlanFolder(string $id): array
    {
        $response = $this->operation(
            'deleteProcessingPlanFolder',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Массовое удаление групп техкарт.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplanfolder/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/processingplanfolder/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlanFolder`.
     * @return DeleteRowResultDto
     */
    public function deleteProcessingPlanFoldersBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteProcessingPlanFoldersBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить группу техкарт.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplanfolder/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/processingplanfolder/{id}` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingPlanFolderDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return ProcessingPlanFolderDto
     */
    public function getProcessingPlanFolderById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanFolderDto
    {
        $response = $this->operation(
            'getProcessingPlanFolderById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanFolderDto::class, $response);
    }

    /**
     * Метаданные групп техкарт.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplanfolder/metadata`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/processingplanfolder/metadata` через Laravel transport.
     * 4. Возвращает ответ как `MetadataDto`.
     *
     * @return MetadataDto
     */
    public function getProcessingPlanFolderMetadata(): \PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto
    {
        $response = $this->operation(
            'getProcessingPlanFolderMetadata',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetadataDto::class, $response);
    }

    /**
     * Получить список групп техкарт.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplanfolder`.
     * 2. собирает query-параметры: `limit`, `offset`.
     * 3. Выполняет `GET entity/processingplanfolder` через Laravel transport.
     * 4. Возвращает ответ как `ProcessingPlanFolderListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @return ProcessingPlanFolderListDto
     */
    public function getProcessingPlanFolders(int $limit = 1000, int $offset = 0): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanFolderListDto
    {
        $response = $this->operation(
            'getProcessingPlanFolders',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanFolderListDto::class, $response);
    }

    /**
     * Изменить группу техкарт.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/processingplanfolder/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/processingplanfolder/{id}` через Laravel transport.
     * 5. Возвращает ответ как `ProcessingPlanFolderDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `ProcessingPlanFolder`.
     * @return ProcessingPlanFolderDto
     */
    public function updateProcessingPlanFolder(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanFolderDto
    {
        $response = $this->operation(
            'updateProcessingPlanFolder',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\ProcessingPlanFolderDto::class, $response);
    }

}
