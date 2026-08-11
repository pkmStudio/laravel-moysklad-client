<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\ProcessingOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `ProcessingOrder` Remap 1.2.
 *
 * Хранит Заказ на производство: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class ProcessingOrderDto extends AbstractDocumentDto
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
        'organization' => 'array',
        'store' => 'array',
        'state' => 'array',
        'processingPlan' => 'array',
        'project' => 'array',
        'owner' => 'array',
        'group' => 'array',
        'attributes' => 'array',
        'files' => 'object',
        'positions' => 'object',
        'quantity' => 'float',
        'processings' => 'array',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'files' => FileListDto::class,
        'positions' => ProcessingOrderPositionListDto::class,
    ];

    /**
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $store
     * @param array<string, mixed> $state
     * @param array<string, mixed> $processingPlan
     * @param array<string, mixed> $project
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $group
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $processings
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
        public array $organization = [],
        public array $store = [],
        public array $state = [],
        public array $processingPlan = [],
        public array $project = [],
        public array $owner = [],
        public array $group = [],
        public array $attributes = [],
        public ?FileListDto $files = null,
        public ?ProcessingOrderPositionListDto $positions = null,
        public ?float $quantity = null,
        public array $processings = [],
        private array $additionalProperties = [],
    ) {}
}
