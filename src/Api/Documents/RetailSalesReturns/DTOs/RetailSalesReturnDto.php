<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailSalesReturns\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `RetailSalesReturn` Remap 1.2.
 *
 * Хранит Розничный возврат: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class RetailSalesReturnDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'agent' => 'array',
        'agentAccount' => 'array',
        'applicable' => 'bool',
        'attributes' => 'array',
        'cashSum' => 'float',
        'code' => 'string',
        'contract' => 'array',
        'created' => 'string',
        'deleted' => 'string',
        'demand' => 'array',
        'description' => 'string',
        'externalCode' => 'string',
        'group' => 'array',
        'moment' => 'string',
        'name' => 'string',
        'noCashSum' => 'float',
        'organization' => 'array',
        'organizationAccount' => 'array',
        'owner' => 'array',
        'positions' => 'object',
        'printed' => 'bool',
        'published' => 'bool',
        'qrSum' => 'float',
        'rate' => 'array',
        'retailShift' => 'array',
        'retailStore' => 'array',
        'shared' => 'bool',
        'state' => 'array',
        'store' => 'array',
        'sum' => 'float',
        'syncId' => 'string',
        'taxSystem' => 'string',
        'updated' => 'string',
        'vatEnabled' => 'bool',
        'vatIncluded' => 'bool',
        'vatSum' => 'float',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'positions' => RetailSalesReturnPositionListDto::class,
    ];

    /**
     * @param array<string, mixed> $agent
     * @param array<string, mixed> $agentAccount
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $contract
     * @param array<string, mixed> $demand
     * @param array<string, mixed> $group
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $organizationAccount
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $rate
     * @param array<string, mixed> $retailShift
     * @param array<string, mixed> $retailStore
     * @param array<string, mixed> $state
     * @param array<string, mixed> $store
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $agent = [],
        public array $agentAccount = [],
        public ?bool $applicable = null,
        public array $attributes = [],
        public ?float $cashSum = null,
        public ?string $code = null,
        public array $contract = [],
        public ?string $created = null,
        public ?string $deleted = null,
        public array $demand = [],
        public ?string $description = null,
        public ?string $externalCode = null,
        public array $group = [],
        public ?string $moment = null,
        public ?string $name = null,
        public ?float $noCashSum = null,
        public array $organization = [],
        public array $organizationAccount = [],
        public array $owner = [],
        public ?RetailSalesReturnPositionListDto $positions = null,
        public ?bool $printed = null,
        public ?bool $published = null,
        public ?float $qrSum = null,
        public array $rate = [],
        public array $retailShift = [],
        public array $retailStore = [],
        public ?bool $shared = null,
        public array $state = [],
        public array $store = [],
        public ?float $sum = null,
        public ?string $syncId = null,
        public ?string $taxSystem = null,
        public ?string $updated = null,
        public ?bool $vatEnabled = null,
        public ?bool $vatIncluded = null,
        public ?float $vatSum = null,
        private array $additionalProperties = [],
    ) {}
}
