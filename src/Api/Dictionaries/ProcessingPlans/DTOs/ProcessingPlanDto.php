<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `ProcessingPlan` Remap 1.2.
 *
 * Хранит техкарту: имя, коды, стоимость производства, тип распределения
 * себестоимости, техпроцесс, группу, позиции материалов/продуктов/этапов,
 * доп. поля и metadata.
 */
final readonly class ProcessingPlanDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $group
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $parent
     * @param array<string, mixed> $processingProcess
     * @param array<int, array<string, mixed>> $attributes
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?bool $archived = null,
        public ?string $code = null,
        public ?float $cost = null,
        public ?string $costDistributionType = null,
        public ?string $externalCode = null,
        public ?string $name = null,
        public array $group = [],
        public array $owner = [],
        public array $parent = [],
        public ?string $pathName = null,
        public array $processingProcess = [],
        public ?bool $shared = null,
        public ?string $updated = null,
        public ?ProcessingPlanStageListDto $stages = null,
        public ?ProcessingPlanMaterialListDto $materials = null,
        public ?ProcessingPlanProductListDto $products = null,
        public array $attributes = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            cost: isset($data['cost']) ? (float) $data['cost'] : null,
            costDistributionType: isset($data['costDistributionType']) ? (string) $data['costDistributionType'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            group: self::arrayValue($data, 'group'),
            owner: self::arrayValue($data, 'owner'),
            parent: self::arrayValue($data, 'parent'),
            pathName: isset($data['pathName']) ? (string) $data['pathName'] : null,
            processingProcess: self::arrayValue($data, 'processingProcess'),
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            stages: isset($data['stages']) && is_array($data['stages']) ? ProcessingPlanStageListDto::fromArray($data['stages']) : null,
            materials: isset($data['materials']) && is_array($data['materials']) ? ProcessingPlanMaterialListDto::fromArray($data['materials']) : null,
            products: isset($data['products']) && is_array($data['products']) ? ProcessingPlanProductListDto::fromArray($data['products']) : null,
            attributes: self::arrayValue($data, 'attributes'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'archived',
                'code',
                'cost',
                'costDistributionType',
                'externalCode',
                'name',
                'group',
                'owner',
                'parent',
                'pathName',
                'processingProcess',
                'shared',
                'updated',
                'stages',
                'materials',
                'products',
                'attributes',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'archived' => $this->archived,
            'code' => $this->code,
            'cost' => $this->cost,
            'costDistributionType' => $this->costDistributionType,
            'externalCode' => $this->externalCode,
            'name' => $this->name,
            'group' => $this->group,
            'owner' => $this->owner,
            'parent' => $this->parent,
            'pathName' => $this->pathName,
            'processingProcess' => $this->processingProcess,
            'shared' => $this->shared,
            'updated' => $this->updated,
            'stages' => $this->stages?->toArray(),
            'materials' => $this->materials?->toArray(),
            'products' => $this->products?->toArray(),
            'attributes' => $this->attributes,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @return array<mixed>
     */
    private static function arrayValue(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];
    }
}
