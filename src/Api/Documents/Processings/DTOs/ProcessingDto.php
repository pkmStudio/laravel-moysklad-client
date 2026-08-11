<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Processings\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `Processing` Remap 1.2.
 *
 * Хранит Техоперация: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class ProcessingDto extends AbstractDocumentDto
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
        'applicable' => 'bool',
        'printed' => 'bool',
        'published' => 'bool',
        'shared' => 'bool',
        'organization' => 'array',
        'organizationAccount' => 'array',
        'processingPlan' => 'array',
        'processingOrder' => 'array',
        'project' => 'array',
        'owner' => 'array',
        'group' => 'array',
        'state' => 'array',
        'attributes' => 'array',
        'files' => 'object',
        'productsStore' => 'array',
        'materialsStore' => 'array',
        'products' => 'object',
        'materials' => 'object',
        'quantity' => 'float',
        'processingSum' => 'float',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'files' => FileListDto::class,
        'products' => ProcessingProductListDto::class,
        'materials' => ProcessingMaterialListDto::class,
    ];

    /**
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $organizationAccount
     * @param array<string, mixed> $processingPlan
     * @param array<string, mixed> $processingOrder
     * @param array<string, mixed> $project
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $group
     * @param array<string, mixed> $state
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $productsStore
     * @param array<string, mixed> $materialsStore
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
        public ?bool $applicable = null,
        public ?bool $printed = null,
        public ?bool $published = null,
        public ?bool $shared = null,
        public array $organization = [],
        public array $organizationAccount = [],
        public array $processingPlan = [],
        public array $processingOrder = [],
        public array $project = [],
        public array $owner = [],
        public array $group = [],
        public array $state = [],
        public array $attributes = [],
        public ?FileListDto $files = null,
        public array $productsStore = [],
        public array $materialsStore = [],
        public ?ProcessingProductListDto $products = null,
        public ?ProcessingMaterialListDto $materials = null,
        public ?float $quantity = null,
        public ?float $processingSum = null,
        private array $additionalProperties = [],
    ) {}
}
