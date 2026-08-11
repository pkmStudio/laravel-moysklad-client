<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Losses\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `Loss` Remap 1.2.
 *
 * Хранит Списание: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class LossDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'applicable' => 'bool',
        'attributes' => 'array',
        'code' => 'string',
        'created' => 'string',
        'deleted' => 'string',
        'description' => 'string',
        'expenseItem' => 'array',
        'externalCode' => 'string',
        'files' => 'object',
        'group' => 'array',
        'moment' => 'string',
        'name' => 'string',
        'organization' => 'array',
        'owner' => 'array',
        'positions' => 'object',
        'printed' => 'bool',
        'project' => 'array',
        'published' => 'bool',
        'rate' => 'array',
        'shared' => 'bool',
        'state' => 'array',
        'store' => 'array',
        'sum' => 'float',
        'syncId' => 'string',
        'updated' => 'string',
        'salesReturn' => 'array',
        'inventory' => 'array',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'files' => FileListDto::class,
        'positions' => LossPositionListDto::class,
    ];

    /**
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $expenseItem
     * @param array<string, mixed> $group
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $project
     * @param array<string, mixed> $rate
     * @param array<string, mixed> $state
     * @param array<string, mixed> $store
     * @param array<string, mixed> $salesReturn
     * @param array<string, mixed> $inventory
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?bool $applicable = null,
        public array $attributes = [],
        public ?string $code = null,
        public ?string $created = null,
        public ?string $deleted = null,
        public ?string $description = null,
        public array $expenseItem = [],
        public ?string $externalCode = null,
        public ?FileListDto $files = null,
        public array $group = [],
        public ?string $moment = null,
        public ?string $name = null,
        public array $organization = [],
        public array $owner = [],
        public ?LossPositionListDto $positions = null,
        public ?bool $printed = null,
        public array $project = [],
        public ?bool $published = null,
        public array $rate = [],
        public ?bool $shared = null,
        public array $state = [],
        public array $store = [],
        public ?float $sum = null,
        public ?string $syncId = null,
        public ?string $updated = null,
        public array $salesReturn = [],
        public array $inventory = [],
        private array $additionalProperties = [],
    ) {}
}
