<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\InternalOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `InternalOrder` Remap 1.2.
 *
 * Хранит Внутренний заказ: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class InternalOrderDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'name' => 'string',
        'code' => 'string',
        'externalCode' => 'string',
        'syncId' => 'string',
        'description' => 'string',
        'created' => 'string',
        'deleted' => 'string',
        'updated' => 'string',
        'moment' => 'string',
        'deliveryPlannedMoment' => 'string',
        'applicable' => 'bool',
        'printed' => 'bool',
        'published' => 'bool',
        'shared' => 'bool',
        'vatEnabled' => 'bool',
        'vatIncluded' => 'bool',
        'vatSum' => 'float',
        'sum' => 'float',
        'organization' => 'array',
        'store' => 'array',
        'state' => 'array',
        'project' => 'array',
        'owner' => 'array',
        'group' => 'array',
        'attributes' => 'array',
        'files' => 'object',
        'rate' => 'array',
        'positions' => 'object',
        'purchaseOrders' => 'array',
        'productionTasks' => 'array',
        'moves' => 'array',
        'processingOrder' => 'array',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'files' => FileListDto::class,
        'positions' => InternalOrderPositionListDto::class,
    ];

    /**
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $store
     * @param array<string, mixed> $state
     * @param array<string, mixed> $project
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $group
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $rate
     * @param array<string, mixed> $purchaseOrders
     * @param array<string, mixed> $productionTasks
     * @param array<string, mixed> $moves
     * @param array<string, mixed> $processingOrder
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $name = null,
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?string $syncId = null,
        public ?string $description = null,
        public ?string $created = null,
        public ?string $deleted = null,
        public ?string $updated = null,
        public ?string $moment = null,
        public ?string $deliveryPlannedMoment = null,
        public ?bool $applicable = null,
        public ?bool $printed = null,
        public ?bool $published = null,
        public ?bool $shared = null,
        public ?bool $vatEnabled = null,
        public ?bool $vatIncluded = null,
        public ?float $vatSum = null,
        public ?float $sum = null,
        public array $organization = [],
        public array $store = [],
        public array $state = [],
        public array $project = [],
        public array $owner = [],
        public array $group = [],
        public array $attributes = [],
        public ?FileListDto $files = null,
        public array $rate = [],
        public ?InternalOrderPositionListDto $positions = null,
        public array $purchaseOrders = [],
        public array $productionTasks = [],
        public array $moves = [],
        public array $processingOrder = [],
        private array $additionalProperties = [],
    ) {}
}
