<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanMaterialDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanMaterialListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanProductDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanProductListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanStageDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs\ProcessingPlanStageListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/processingplans`.
 */
interface ProcessingPlansApiInterface extends MoySkladApiInterface
{
    public function getProcessingPlans(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ProcessingPlanListDto;

    public function createProcessingPlan(ProcessingPlanDto $processingPlan, ?string $expand = null): ProcessingPlanDto;

    /**
     * @param MoySkladDtoCollection<ProcessingPlanDto> $processingPlans
     * @return MoySkladDtoCollection<ProcessingPlanDto>
     */
    public function createProcessingPlanBatch(MoySkladDtoCollection $processingPlans, ?string $expand = null): MoySkladDtoCollection;

    public function getProcessingPlanById(string $id, ?string $expand = null): ProcessingPlanDto;

    public function updateProcessingPlan(string $id, ProcessingPlanDto $processingPlan, ?string $expand = null): ProcessingPlanDto;

    public function deleteProcessingPlan(string $id): void;

    /**
     * @param MoySkladDtoCollection<ProcessingPlanDto> $processingPlans
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingPlansBatch(MoySkladDtoCollection $processingPlans): MoySkladDtoCollection;

    public function getProcessingPlanMetadata(?string $expand = null): MetadataDto;

    public function getProcessingPlanMetadataAttribute(int $limit = 1000, int $offset = 0): AttributeMetaInfoListDto;

    public function createProcessingPlanMetadataAttribute(AttributeMetaInfoDto $attribute): AttributeMetaInfoDto;

    public function getProcessingPlanMetadataAttributeById(string $id): AttributeMetaInfoListDto;

    public function updateProcessingPlanMetadataAttributeById(string $id, AttributeMetaInfoDto $attribute): AttributeMetaInfoDto;

    public function deleteProcessingPlanMetadataAttributeById(string $id): void;

    public function getProcessingPlanMaterials(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
    ): ProcessingPlanMaterialListDto;

    public function createProcessingPlanMaterials(
        string $id,
        ProcessingPlanMaterialDto $material,
        ?string $expand = null,
    ): ProcessingPlanMaterialDto;

    public function getProcessingPlanMaterialById(string $id, string $positionId, ?string $expand = null): ProcessingPlanMaterialDto;

    public function updateProcessingPlanMaterial(
        string $id,
        string $positionId,
        ProcessingPlanMaterialDto $material,
        ?string $expand = null,
    ): ProcessingPlanMaterialDto;

    public function deleteProcessingPlanMaterial(string $id, string $positionId): void;

    /**
     * @param MoySkladDtoCollection<ProcessingPlanMaterialDto> $materials
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingPlanMaterialsBatch(string $id, MoySkladDtoCollection $materials): MoySkladDtoCollection;

    public function getProcessingPlanProducts(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
    ): ProcessingPlanProductListDto;

    public function createProcessingPlanProducts(
        string $id,
        ProcessingPlanProductDto $product,
        ?string $expand = null,
    ): ProcessingPlanProductDto;

    public function getProcessingPlanProductById(string $id, string $positionId, ?string $expand = null): ProcessingPlanProductDto;

    public function updateProcessingPlanProduct(
        string $id,
        string $positionId,
        ProcessingPlanProductDto $product,
        ?string $expand = null,
    ): ProcessingPlanProductDto;

    public function deleteProcessingPlanProduct(string $id, string $positionId): void;

    /**
     * @param MoySkladDtoCollection<ProcessingPlanProductDto> $products
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteProcessingPlanProductsBatch(string $id, MoySkladDtoCollection $products): MoySkladDtoCollection;

    public function getProcessingPlanStages(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $expand = null,
    ): ProcessingPlanStageListDto;

    public function getProcessingPlanStageById(string $id, string $positionId, ?string $expand = null): ProcessingPlanStageDto;

    public function updateProcessingPlanStage(
        string $id,
        string $positionId,
        ProcessingPlanStageDto $stage,
        ?string $expand = null,
    ): ProcessingPlanStageDto;
}
