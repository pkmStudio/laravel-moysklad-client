<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Services;

use PkmStudio\MoySkladClient\Api\Dictionaries\Services\Contracts\ServicesApiInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileUploadDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Services\DTOs\ServiceDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Services\DTOs\ServiceListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ServicesApi implements ServicesApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список услуг.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/service` через Laravel transport.
     * 3. Возвращает ответ как `ServiceListDto` с коллекцией `ServiceDto` в `rows`.
     *
     * @return ServiceListDto
     */
    public function getServices(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ServiceListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Service->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
            ]),
        ));

        return ServiceListDto::fromArray($response->array());
    }

    /**
     * Получает услугу по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/service/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `ServiceDto`.
     *
     * @return ServiceDto
     */
    public function getServiceById(string $id, ?string $expand = null): ServiceDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Service->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ));

        return ServiceDto::fromArray($response->array());
    }

    /**
     * Создает услугу.
     *
     * Шаги:
     * 1. Принимает `ServiceDto` с полями услуги.
     * 2. Сериализует DTO в JSON payload.
     * 3. Выполняет `POST entity/service`.
     * 4. Возвращает созданную услугу как `ServiceDto`.
     *
     * @return ServiceDto
     */
    public function createService(ServiceDto $service, ?string $expand = null): ServiceDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Service->endpoint(),
            $service,
            $this->query(['expand' => $expand]),
        ));

        return ServiceDto::fromArray($response->array());
    }

    /**
     * Создает или обновляет услуги пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `ServiceDto`.
     * 2. Сериализует коллекцию в JSON-массив до 1000 элементов.
     * 3. Выполняет `POST entity/service/batch`.
     * 4. Возвращает результат как коллекцию `ServiceDto`.
     *
     * @return MoySkladDtoCollection<ServiceDto>
     */
    public function createServicesBatch(MoySkladDtoCollection $services, ?string $expand = null): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Service->endpoint().'/batch',
            $services,
            $this->query(['expand' => $expand]),
        ));

        return MoySkladDtoCollection::fromBatchRows(ServiceDto::class, $response->array());
    }

    /**
     * Обновляет услугу по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/service/{id}`.
     * 2. Сериализует `ServiceDto` в JSON payload.
     * 3. Выполняет `PUT entity/service/{id}`.
     * 4. Возвращает обновленную услугу как `ServiceDto`.
     *
     * @return ServiceDto
     */
    public function updateService(string $id, ServiceDto $service, ?string $expand = null): ServiceDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Service->endpoint()."/{$id}",
            $service,
            $this->query(['expand' => $expand]),
        ));

        return ServiceDto::fromArray($response->array());
    }

    /**
     * Удаляет услугу по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/service/{id}`.
     * 2. Выполняет `DELETE entity/service/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteService(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Service->endpoint()."/{$id}"));
    }

    /**
     * Удаляет услуги пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых услуг.
     * 2. Выполняет `POST entity/service/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteServicesBatch(MoySkladDtoCollection $services): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Service->endpoint().'/delete',
            $services,
        ));

        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $response->array());
    }

    /**
     * Получает файлы услуги.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/service/{id}/files`.
     * 2. Передает query-параметры `limit` и `offset`.
     * 3. Возвращает список файлов как `FileListDto`.
     *
     * @return FileListDto
     */
    public function getServiceFiles(string $id, int $limit = 1000, int $offset = 0): FileListDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Service->endpoint()."/{$id}/files",
            $this->query(['limit' => $limit, 'offset' => $offset]),
        ));

        return FileListDto::fromArray($response->array());
    }

    /**
     * Добавляет файлы к услуге.
     *
     * Шаги:
     * 1. Принимает коллекцию `FileUploadDto`.
     * 2. Выполняет `POST entity/service/{id}/files`.
     * 3. Возвращает коллекцию загруженных файлов как `FileDto`.
     *
     * @return MoySkladDtoCollection<FileDto>
     */
    public function addServiceFiles(string $id, MoySkladDtoCollection $files): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Service->endpoint()."/{$id}/files",
            $files,
        ));

        return MoySkladDtoCollection::fromBatchRows(FileDto::class, $response->array());
    }

    /**
     * Удаляет файл услуги.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$fileId` в `entity/service/{id}/files/{fileId}`.
     * 2. Выполняет `DELETE`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteServiceFile(string $id, string $fileId): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::Service->endpoint()."/{$id}/files/{$fileId}"));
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
