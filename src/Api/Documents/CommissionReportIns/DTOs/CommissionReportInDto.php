<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\CommissionReportIns\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `CommissionReportIn` Remap 1.2.
 *
 * Хранит Полученный отчет комиссионера (commissionreportin): поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class CommissionReportInDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'agent' => 'array',
        'agentAccount' => 'array',
        'applicable' => 'bool',
        'attributes' => 'array',
        'code' => 'string',
        'commissionOverhead' => 'array',
        'commissionPeriodEnd' => 'string',
        'commissionPeriodStart' => 'string',
        'commitentSum' => 'float',
        'contract' => 'array',
        'created' => 'string',
        'deleted' => 'string',
        'description' => 'string',
        'externalCode' => 'string',
        'files' => 'object',
        'group' => 'array',
        'moment' => 'string',
        'name' => 'string',
        'organization' => 'array',
        'organizationAccount' => 'array',
        'owner' => 'array',
        'payedSum' => 'float',
        'positions' => 'object',
        'printed' => 'bool',
        'project' => 'array',
        'published' => 'bool',
        'rate' => 'array',
        'returnToCommissionerPositions' => 'array',
        'rewardPercent' => 'int',
        'rewardType' => 'string',
        'salesChannel' => 'array',
        'shared' => 'bool',
        'state' => 'array',
        'sum' => 'float',
        'syncId' => 'string',
        'updated' => 'string',
        'vatEnabled' => 'bool',
        'vatIncluded' => 'bool',
        'vatSum' => 'float',
        'payments' => 'array',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'files' => FileListDto::class,
        'positions' => CommissionReportInPositionListDto::class,
    ];

    /**
     * @param array<string, mixed> $agent
     * @param array<string, mixed> $agentAccount
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $commissionOverhead
     * @param array<string, mixed> $contract
     * @param array<string, mixed> $group
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $organizationAccount
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $project
     * @param array<string, mixed> $rate
     * @param array<string, mixed> $returnToCommissionerPositions
     * @param array<string, mixed> $salesChannel
     * @param array<string, mixed> $state
     * @param array<string, mixed> $payments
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
        public ?string $code = null,
        public array $commissionOverhead = [],
        public ?string $commissionPeriodEnd = null,
        public ?string $commissionPeriodStart = null,
        public ?float $commitentSum = null,
        public array $contract = [],
        public ?string $created = null,
        public ?string $deleted = null,
        public ?string $description = null,
        public ?string $externalCode = null,
        public ?FileListDto $files = null,
        public array $group = [],
        public ?string $moment = null,
        public ?string $name = null,
        public array $organization = [],
        public array $organizationAccount = [],
        public array $owner = [],
        public ?float $payedSum = null,
        public ?CommissionReportInPositionListDto $positions = null,
        public ?bool $printed = null,
        public array $project = [],
        public ?bool $published = null,
        public array $rate = [],
        public array $returnToCommissionerPositions = [],
        public ?int $rewardPercent = null,
        public ?string $rewardType = null,
        public array $salesChannel = [],
        public ?bool $shared = null,
        public array $state = [],
        public ?float $sum = null,
        public ?string $syncId = null,
        public ?string $updated = null,
        public ?bool $vatEnabled = null,
        public ?bool $vatIncluded = null,
        public ?float $vatSum = null,
        public array $payments = [],
        private array $additionalProperties = [],
    ) {}
}
