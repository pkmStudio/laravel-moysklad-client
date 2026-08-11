<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CashIns\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `CashIn` Remap 1.2.
 *
 * Хранит Приходный ордер: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class CashInDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'applicable' => 'bool',
        'name' => 'string',
        'code' => 'string',
        'externalCode' => 'string',
        'syncId' => 'string',
        'description' => 'string',
        'created' => 'string',
        'deleted' => 'string',
        'updated' => 'string',
        'moment' => 'string',
        'attributes' => 'array',
        'contract' => 'array',
        'files' => 'object',
        'paymentPurpose' => 'string',
        'printed' => 'bool',
        'project' => 'array',
        'published' => 'bool',
        'owner' => 'array',
        'group' => 'array',
        'salesChannel' => 'array',
        'shared' => 'bool',
        'state' => 'array',
        'rate' => 'array',
        'organization' => 'array',
        'agent' => 'array',
        'sum' => 'float',
        'vatSum' => 'float',
        'factureOut' => 'array',
        'operations' => 'array',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'files' => FileListDto::class,
    ];

    /**
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $contract
     * @param array<string, mixed> $project
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $group
     * @param array<string, mixed> $salesChannel
     * @param array<string, mixed> $state
     * @param array<string, mixed> $rate
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $agent
     * @param array<string, mixed> $factureOut
     * @param array<string, mixed> $operations
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?bool $applicable = null,
        public ?string $name = null,
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?string $syncId = null,
        public ?string $description = null,
        public ?string $created = null,
        public ?string $deleted = null,
        public ?string $updated = null,
        public ?string $moment = null,
        public array $attributes = [],
        public array $contract = [],
        public ?FileListDto $files = null,
        public ?string $paymentPurpose = null,
        public ?bool $printed = null,
        public array $project = [],
        public ?bool $published = null,
        public array $owner = [],
        public array $group = [],
        public array $salesChannel = [],
        public ?bool $shared = null,
        public array $state = [],
        public array $rate = [],
        public array $organization = [],
        public array $agent = [],
        public ?float $sum = null,
        public ?float $vatSum = null,
        public array $factureOut = [],
        public array $operations = [],
        private array $additionalProperties = [],
    ) {}
}
