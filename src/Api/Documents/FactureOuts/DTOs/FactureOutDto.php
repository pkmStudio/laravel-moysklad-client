<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\FactureOuts\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `FactureOut` Remap 1.2.
 *
 * Хранит Счет-фактура выданный (factureout): поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class FactureOutDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'agent' => 'array',
        'applicable' => 'bool',
        'attributes' => 'array',
        'code' => 'string',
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
        'owner' => 'array',
        'printed' => 'bool',
        'published' => 'bool',
        'rate' => 'array',
        'shared' => 'bool',
        'state' => 'array',
        'stateContractId' => 'string',
        'sum' => 'float',
        'syncId' => 'string',
        'updated' => 'string',
        'advancePaymentVat' => 'int',
        'paymentPurpose' => 'string',
        'vatSum' => 'float',
        'demands' => 'array',
        'payments' => 'array',
        'returns' => 'array',
        'consignee' => 'array',
        'paymentNumber' => 'string',
        'paymentDate' => 'string',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'files' => FileListDto::class,
    ];

    /**
     * @param array<string, mixed> $agent
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $contract
     * @param array<string, mixed> $group
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $rate
     * @param array<string, mixed> $state
     * @param array<string, mixed> $demands
     * @param array<string, mixed> $payments
     * @param array<string, mixed> $returns
     * @param array<string, mixed> $consignee
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $agent = [],
        public ?bool $applicable = null,
        public array $attributes = [],
        public ?string $code = null,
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
        public array $owner = [],
        public ?bool $printed = null,
        public ?bool $published = null,
        public array $rate = [],
        public ?bool $shared = null,
        public array $state = [],
        public ?string $stateContractId = null,
        public ?float $sum = null,
        public ?string $syncId = null,
        public ?string $updated = null,
        public ?int $advancePaymentVat = null,
        public ?string $paymentPurpose = null,
        public ?float $vatSum = null,
        public array $demands = [],
        public array $payments = [],
        public array $returns = [],
        public array $consignee = [],
        public ?string $paymentNumber = null,
        public ?string $paymentDate = null,
        private array $additionalProperties = [],
    ) {}
}
