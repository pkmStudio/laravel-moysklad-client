<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Supplies\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `Supply` Remap 1.2.
 *
 * Хранит Приемка: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class SupplyDto extends AbstractDocumentDto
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
        'incomingDate' => 'string',
        'incomingNumber' => 'string',
        'applicable' => 'bool',
        'printed' => 'bool',
        'published' => 'bool',
        'shared' => 'bool',
        'vatEnabled' => 'bool',
        'vatIncluded' => 'bool',
        'vatSum' => 'float',
        'sum' => 'float',
        'payedSum' => 'float',
        'organization' => 'array',
        'organizationAccount' => 'array',
        'agent' => 'array',
        'agentAccount' => 'array',
        'store' => 'array',
        'state' => 'array',
        'contract' => 'array',
        'project' => 'array',
        'owner' => 'array',
        'group' => 'array',
        'attributes' => 'array',
        'files' => 'object',
        'rate' => 'array',
        'overhead' => 'array',
        'positions' => 'object',
        'purchaseOrder' => 'array',
        'factureIn' => 'array',
        'invoicesIn' => 'array',
        'payments' => 'array',
        'productionTask' => 'array',
        'returns' => 'array',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'files' => FileListDto::class,
        'positions' => SupplyPositionListDto::class,
    ];

    /**
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $organizationAccount
     * @param array<string, mixed> $agent
     * @param array<string, mixed> $agentAccount
     * @param array<string, mixed> $store
     * @param array<string, mixed> $state
     * @param array<string, mixed> $contract
     * @param array<string, mixed> $project
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $group
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $rate
     * @param array<string, mixed> $overhead
     * @param array<string, mixed> $purchaseOrder
     * @param array<string, mixed> $factureIn
     * @param array<string, mixed> $invoicesIn
     * @param array<string, mixed> $payments
     * @param array<string, mixed> $productionTask
     * @param array<string, mixed> $returns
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
        public ?string $incomingDate = null,
        public ?string $incomingNumber = null,
        public ?bool $applicable = null,
        public ?bool $printed = null,
        public ?bool $published = null,
        public ?bool $shared = null,
        public ?bool $vatEnabled = null,
        public ?bool $vatIncluded = null,
        public ?float $vatSum = null,
        public ?float $sum = null,
        public ?float $payedSum = null,
        public array $organization = [],
        public array $organizationAccount = [],
        public array $agent = [],
        public array $agentAccount = [],
        public array $store = [],
        public array $state = [],
        public array $contract = [],
        public array $project = [],
        public array $owner = [],
        public array $group = [],
        public array $attributes = [],
        public ?FileListDto $files = null,
        public array $rate = [],
        public array $overhead = [],
        public ?SupplyPositionListDto $positions = null,
        public array $purchaseOrder = [],
        public array $factureIn = [],
        public array $invoicesIn = [],
        public array $payments = [],
        public array $productionTask = [],
        public array $returns = [],
        private array $additionalProperties = [],
    ) {}
}
