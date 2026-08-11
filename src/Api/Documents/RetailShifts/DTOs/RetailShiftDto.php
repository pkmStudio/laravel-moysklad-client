<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailShifts\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `RetailShift` Remap 1.2.
 *
 * Хранит Розничная смена: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class RetailShiftDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'name' => 'string',
        'moment' => 'string',
        'retailStore' => 'array',
        'payments' => 'array',
        'acquire' => 'array',
        'agentAccount' => 'array',
        'attributes' => 'array',
        'bankComission' => 'float',
        'bankPercent' => 'float',
        'cheque' => 'array',
        'closeDate' => 'string',
        'contract' => 'array',
        'created' => 'string',
        'deleted' => 'string',
        'description' => 'string',
        'externalCode' => 'string',
        'files' => 'object',
        'group' => 'array',
        'operations' => 'array',
        'organization' => 'array',
        'organizationAccount' => 'array',
        'owner' => 'array',
        'paymentOperations' => 'array',
        'printed' => 'bool',
        'proceedsCash' => 'float',
        'proceedsNoCash' => 'float',
        'published' => 'bool',
        'qrAcquire' => 'array',
        'qrBankComission' => 'float',
        'qrBankPercent' => 'float',
        'receivedCash' => 'float',
        'receivedNoCash' => 'float',
        'shared' => 'bool',
        'store' => 'array',
        'syncId' => 'string',
        'updated' => 'string',
        'vatEnabled' => 'bool',
        'vatIncluded' => 'bool',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'files' => FileListDto::class,
    ];

    /**
     * @param array<string, mixed> $retailStore
     * @param array<string, mixed> $payments
     * @param array<string, mixed> $acquire
     * @param array<string, mixed> $agentAccount
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $cheque
     * @param array<string, mixed> $contract
     * @param array<string, mixed> $group
     * @param array<string, mixed> $operations
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $organizationAccount
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $paymentOperations
     * @param array<string, mixed> $qrAcquire
     * @param array<string, mixed> $store
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $name = null,
        public ?string $moment = null,
        public array $retailStore = [],
        public array $payments = [],
        public array $acquire = [],
        public array $agentAccount = [],
        public array $attributes = [],
        public ?float $bankComission = null,
        public ?float $bankPercent = null,
        public array $cheque = [],
        public ?string $closeDate = null,
        public array $contract = [],
        public ?string $created = null,
        public ?string $deleted = null,
        public ?string $description = null,
        public ?string $externalCode = null,
        public ?FileListDto $files = null,
        public array $group = [],
        public array $operations = [],
        public array $organization = [],
        public array $organizationAccount = [],
        public array $owner = [],
        public array $paymentOperations = [],
        public ?bool $printed = null,
        public ?float $proceedsCash = null,
        public ?float $proceedsNoCash = null,
        public ?bool $published = null,
        public array $qrAcquire = [],
        public ?float $qrBankComission = null,
        public ?float $qrBankPercent = null,
        public ?float $receivedCash = null,
        public ?float $receivedNoCash = null,
        public ?bool $shared = null,
        public array $store = [],
        public ?string $syncId = null,
        public ?string $updated = null,
        public ?bool $vatEnabled = null,
        public ?bool $vatIncluded = null,
        private array $additionalProperties = [],
    ) {}
}
