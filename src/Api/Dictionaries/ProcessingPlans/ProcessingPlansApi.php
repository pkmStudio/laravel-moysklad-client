<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\Contracts\ProcessingPlansApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanMaterialDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanMaterialListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanProductDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanProductListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanStageDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanStageListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class ProcessingPlansApi implements ProcessingPlansApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список техкарт.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/processingplan` через Laravel transport.
     * 3. Возвращает ответ как `ProcessingPlanListDto` с коллекцией `ProcessingPlanDto` в `rows`.
     *
     * @return ProcessingPlanListDto
     */
    public function getProcessingPlans(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ProcessingPlanListDto {
        return ProcessingPlanListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlan->endpoint(),
            $this->query(compact('limit', 'offset', 'search', 'filter', 'expand', 'order')),
        ))->array());
    }

    /**
     * Создает техкарту.
     *
     * Шаги:
     * 1. Принимает `ProcessingPlanDto` с именем, техпроцессом и продуктами техкарты.
     * 2. Выполняет `POST entity/processingplan`.
     * 3. Возвращает созданную техкарту как `ProcessingPlanDto`.
     *
     * @return ProcessingPlanDto
     */
    public function createProcessingPlan(ProcessingPlanDto $processingPlan, ?string $expand = null): ProcessingPlanDto
    {
        return ProcessingPlanDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::ProcessingPlan->endpoint(),
            $processingPlan,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Создает или обновляет техкарты пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `ProcessingPlanDto`.
     * 2. Выполняет `POST entity/processingplan/batch`.
     * 3. Возвращает результат как коллекцию `ProcessingPlanDto`.
     *
     * @param MoySkladDtoCollection<ProcessingPlanDto> $processingPlans
     * @return MoySkladDtoCollection<ProcessingPlanDto>
     */
    public function createProcessingPlanBatch(MoySkladDtoCollection $processingPlans, ?string $expand = null): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromBatchRows(ProcessingPlanDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ProcessingPlan->endpoint().'/batch',
            $processingPlans,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает техкарту по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingplan/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `ProcessingPlanDto`.
     *
     * @return ProcessingPlanDto
     */
    public function getProcessingPlanById(string $id, ?string $expand = null): ProcessingPlanDto
    {
        return ProcessingPlanDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlan->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет техкарту по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingplan/{id}`.
     * 2. Сериализует `ProcessingPlanDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `ProcessingPlanDto`.
     *
     * @return ProcessingPlanDto
     */
    public function updateProcessingPlan(string $id, ProcessingPlanDto $processingPlan, ?string $expand = null): ProcessingPlanDto
    {
        return ProcessingPlanDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::ProcessingPlan->endpoint()."/{$id}",
            $processingPlan,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет техкарту по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingplan/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProcessingPlan(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::ProcessingPlan->endpoint()."/{$id}"));
    }

    /**
     * Удаляет техкарты пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых техкарт.
     * 2. Выполняет `POST entity/processingplan/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<ProcessingPlanDto> $processingPlans
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingPlansBatch(MoySkladDtoCollection $processingPlans): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ProcessingPlan->endpoint().'/delete',
            $processingPlans,
        ))->array());
    }

    /**
     * Получает metadata техкарт.
     *
     * Шаги:
     * 1. Передает query-параметр `expand`, если он задан.
     * 2. Выполняет `GET entity/processingplan/metadata`.
     * 3. Возвращает metadata как `MetadataDto`.
     */
    public function getProcessingPlanMetadata(?string $expand = null): MetadataDto
    {
        return MetadataDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlan->endpoint().'/metadata',
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает metadata доп. полей техкарт.
     *
     * Шаги:
     * 1. Передает параметры пагинации.
     * 2. Выполняет `GET entity/processingplan/metadata/attributes`.
     * 3. Возвращает `AttributeMetaInfoListDto`.
     */
    public function getProcessingPlanMetadataAttribute(int $limit = 1000, int $offset = 0): AttributeMetaInfoListDto
    {
        return AttributeMetaInfoListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlan->endpoint().'/metadata/attributes',
            $this->query(['limit' => $limit, 'offset' => $offset]),
        ))->array());
    }

    /**
     * Создает metadata доп. поле техкарты.
     *
     * Шаги:
     * 1. Принимает `AttributeMetaInfoDto`.
     * 2. Выполняет `POST entity/processingplan/metadata/attributes`.
     * 3. Возвращает созданное описание поля.
     */
    public function createProcessingPlanMetadataAttribute(AttributeMetaInfoDto $attribute): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::ProcessingPlan->endpoint().'/metadata/attributes',
            $attribute,
        ))->array());
    }

    /**
     * Получает metadata доп. поле техкарты по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingplan/metadata/attributes/{id}`.
     * 2. Выполняет GET-запрос.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`, как указано в OpenAPI.
     */
    public function getProcessingPlanMetadataAttributeById(string $id): AttributeMetaInfoListDto
    {
        return AttributeMetaInfoListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlan->endpoint()."/metadata/attributes/{$id}",
        ))->array());
    }

    /**
     * Обновляет metadata доп. поле техкарты.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingplan/metadata/attributes/{id}`.
     * 2. Сериализует `AttributeMetaInfoDto` в JSON payload.
     * 3. Возвращает обновленное описание поля как `AttributeMetaInfoDto`.
     */
    public function updateProcessingPlanMetadataAttributeById(string $id, AttributeMetaInfoDto $attribute): AttributeMetaInfoDto
    {
        return AttributeMetaInfoDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::ProcessingPlan->endpoint()."/metadata/attributes/{$id}",
            $attribute,
        ))->array());
    }

    /**
     * Удаляет metadata доп. поле техкарты.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingplan/metadata/attributes/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProcessingPlanMetadataAttributeById(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::ProcessingPlan->endpoint()."/metadata/attributes/{$id}",
        ));
    }

    /**
     * Получает материалы техкарты.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingplan/{id}/materials`.
     * 2. Передает параметры пагинации и `expand`.
     * 3. Возвращает список материалов как `ProcessingPlanMaterialListDto`.
     */
    public function getProcessingPlanMaterials(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
    ): ProcessingPlanMaterialListDto {
        return ProcessingPlanMaterialListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlan->endpoint()."/{$id}/materials",
            $this->query(['limit' => $limit, 'offset' => $offset, 'expand' => $expand]),
        ))->array());
    }

    /**
     * Создает материал техкарты.
     *
     * Шаги:
     * 1. Принимает `ProcessingPlanMaterialDto`.
     * 2. Выполняет `POST entity/processingplan/{id}/materials`.
     * 3. Возвращает созданный материал как `ProcessingPlanMaterialDto`.
     */
    public function createProcessingPlanMaterials(
        string $id,
        ProcessingPlanMaterialDto $material,
        ?string $expand = null,
    ): ProcessingPlanMaterialDto {
        return ProcessingPlanMaterialDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::ProcessingPlan->endpoint()."/{$id}/materials",
            $material,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает материал техкарты по ID позиции.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$positionId` в URI материала.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает материал как `ProcessingPlanMaterialDto`.
     */
    public function getProcessingPlanMaterialById(string $id, string $positionId, ?string $expand = null): ProcessingPlanMaterialDto
    {
        return ProcessingPlanMaterialDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlan->endpoint()."/{$id}/materials/{$positionId}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет материал техкарты.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$positionId` в URI материала.
     * 2. Сериализует `ProcessingPlanMaterialDto`.
     * 3. Возвращает обновленный материал как `ProcessingPlanMaterialDto`.
     */
    public function updateProcessingPlanMaterial(
        string $id,
        string $positionId,
        ProcessingPlanMaterialDto $material,
        ?string $expand = null,
    ): ProcessingPlanMaterialDto {
        return ProcessingPlanMaterialDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::ProcessingPlan->endpoint()."/{$id}/materials/{$positionId}",
            $material,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет материал техкарты.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$positionId` в URI материала.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProcessingPlanMaterial(string $id, string $positionId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::ProcessingPlan->endpoint()."/{$id}/materials/{$positionId}",
        ));
    }

    /**
     * Удаляет материалы техкарты пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию материалов или meta-ссылок удаляемых позиций.
     * 2. Выполняет `POST entity/processingplan/{id}/materials/delete`.
     * 3. Возвращает результат удаления как коллекцию `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<ProcessingPlanMaterialDto> $materials
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingPlanMaterialsBatch(string $id, MoySkladDtoCollection $materials): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ProcessingPlan->endpoint()."/{$id}/materials/delete",
            $materials,
        ))->array());
    }

    /**
     * Получает продукты техкарты.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingplan/{id}/products`.
     * 2. Передает параметры пагинации и `expand`.
     * 3. Возвращает список продуктов как `ProcessingPlanProductListDto`.
     */
    public function getProcessingPlanProducts(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
    ): ProcessingPlanProductListDto {
        return ProcessingPlanProductListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlan->endpoint()."/{$id}/products",
            $this->query(['limit' => $limit, 'offset' => $offset, 'expand' => $expand]),
        ))->array());
    }

    /**
     * Создает продукт техкарты.
     *
     * Шаги:
     * 1. Принимает `ProcessingPlanProductDto`.
     * 2. Выполняет `POST entity/processingplan/{id}/products`.
     * 3. Возвращает созданный продукт как `ProcessingPlanProductDto`.
     */
    public function createProcessingPlanProducts(
        string $id,
        ProcessingPlanProductDto $product,
        ?string $expand = null,
    ): ProcessingPlanProductDto {
        return ProcessingPlanProductDto::fromArray($this->client->send(MoySkladRequest::post(
            EntityType::ProcessingPlan->endpoint()."/{$id}/products",
            $product,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Получает продукт техкарты по ID позиции.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$positionId` в URI продукта.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает продукт как `ProcessingPlanProductDto`.
     */
    public function getProcessingPlanProductById(string $id, string $positionId, ?string $expand = null): ProcessingPlanProductDto
    {
        return ProcessingPlanProductDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlan->endpoint()."/{$id}/products/{$positionId}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет продукт техкарты.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$positionId` в URI продукта.
     * 2. Сериализует `ProcessingPlanProductDto`.
     * 3. Возвращает обновленный продукт как `ProcessingPlanProductDto`.
     */
    public function updateProcessingPlanProduct(
        string $id,
        string $positionId,
        ProcessingPlanProductDto $product,
        ?string $expand = null,
    ): ProcessingPlanProductDto {
        return ProcessingPlanProductDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::ProcessingPlan->endpoint()."/{$id}/products/{$positionId}",
            $product,
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Удаляет продукт техкарты.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$positionId` в URI продукта.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteProcessingPlanProduct(string $id, string $positionId): void
    {
        $this->client->send(MoySkladRequest::delete(
            EntityType::ProcessingPlan->endpoint()."/{$id}/products/{$positionId}",
        ));
    }

    /**
     * Удаляет продукты техкарты пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию продуктов или meta-ссылок удаляемых позиций.
     * 2. Выполняет `POST entity/processingplan/{id}/products/delete`.
     * 3. Возвращает результат удаления как коллекцию `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<ProcessingPlanProductDto> $products
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingPlanProductsBatch(string $id, MoySkladDtoCollection $products): MoySkladDtoCollection
    {
        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $this->client->send(MoySkladRequest::post(
            EntityType::ProcessingPlan->endpoint()."/{$id}/products/delete",
            $products,
        ))->array());
    }

    /**
     * Получает этапы техкарты.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/processingplan/{id}/stages`.
     * 2. Передает параметры пагинации и `expand`.
     * 3. Возвращает список этапов как `ProcessingPlanStageListDto`.
     */
    public function getProcessingPlanStages(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
    ): ProcessingPlanStageListDto {
        return ProcessingPlanStageListDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlan->endpoint()."/{$id}/stages",
            $this->query(['limit' => $limit, 'offset' => $offset, 'expand' => $expand]),
        ))->array());
    }

    /**
     * Получает этап техкарты по ID позиции.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$positionId` в URI этапа.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает этап как `ProcessingPlanStageDto`.
     */
    public function getProcessingPlanStageById(string $id, string $positionId, ?string $expand = null): ProcessingPlanStageDto
    {
        return ProcessingPlanStageDto::fromArray($this->client->send(MoySkladRequest::get(
            EntityType::ProcessingPlan->endpoint()."/{$id}/stages/{$positionId}",
            $this->query(['expand' => $expand]),
        ))->array());
    }

    /**
     * Обновляет этап техкарты.
     *
     * Шаги:
     * 1. Подставляет `$id` и `$positionId` в URI этапа.
     * 2. Сериализует `ProcessingPlanStageDto`.
     * 3. Возвращает обновленный этап как `ProcessingPlanStageDto`.
     */
    public function updateProcessingPlanStage(
        string $id,
        string $positionId,
        ProcessingPlanStageDto $stage,
        ?string $expand = null,
    ): ProcessingPlanStageDto {
        return ProcessingPlanStageDto::fromArray($this->client->send(MoySkladRequest::put(
            EntityType::ProcessingPlan->endpoint()."/{$id}/stages/{$positionId}",
            $stage,
            $this->query(['expand' => $expand]),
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
