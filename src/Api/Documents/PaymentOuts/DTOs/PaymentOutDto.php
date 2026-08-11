<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\PaymentOuts\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `PaymentOut` Remap 1.2.
 *
 * Хранит Исходящий платеж: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class PaymentOutDto extends AbstractDocumentDto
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
        'owner' => 'array',
        'group' => 'array',
        'applicable' => 'bool',
        'printed' => 'bool',
        'published' => 'bool',
        'rate' => 'array',
        'organization' => 'array',
        'agent' => 'array',
        'expenseItem' => 'array',
        'attributes' => 'array',
        'contract' => 'array',
        'files' => 'object',
        'noClosingDocs' => 'bool',
        'paymentPurpose' => 'string',
        'project' => 'array',
        'salesChannel' => 'array',
        'shared' => 'bool',
        'state' => 'array',
        'sum' => 'float',
        'vatSum' => 'float',
        'factureIn' => 'array',
        'agentAccount' => 'array',
        'organizationAccount' => 'array',
        'operations' => 'array',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'files' => FileListDto::class,
    ];

    /**
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $group
     * @param array<string, mixed> $rate
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $agent
     * @param array<string, mixed> $expenseItem
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $contract
     * @param array<string, mixed> $project
     * @param array<string, mixed> $salesChannel
     * @param array<string, mixed> $state
     * @param array<string, mixed> $factureIn
     * @param array<string, mixed> $agentAccount
     * @param array<string, mixed> $organizationAccount
     * @param array<string, mixed> $operations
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
        public array $owner = [],
        public array $group = [],
        public ?bool $applicable = null,
        public ?bool $printed = null,
        public ?bool $published = null,
        public array $rate = [],
        public array $organization = [],
        public array $agent = [],
        public array $expenseItem = [],
        public array $attributes = [],
        public array $contract = [],
        public ?FileListDto $files = null,
        public ?bool $noClosingDocs = null,
        public ?string $paymentPurpose = null,
        public array $project = [],
        public array $salesChannel = [],
        public ?bool $shared = null,
        public array $state = [],
        public ?float $sum = null,
        public ?float $vatSum = null,
        public array $factureIn = [],
        public array $agentAccount = [],
        public array $organizationAccount = [],
        public array $operations = [],
        private array $additionalProperties = [],
    ) {}
}
