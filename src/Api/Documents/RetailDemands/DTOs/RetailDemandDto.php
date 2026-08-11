<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\RetailDemands\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `RetailDemand` Remap 1.2.
 *
 * Хранит Розничная продажа: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class RetailDemandDto extends AbstractDocumentDto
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
        'vatEnabled' => 'bool',
        'vatIncluded' => 'bool',
        'vatSum' => 'float',
        'sum' => 'float',
        'payedSum' => 'float',
        'cashSum' => 'float',
        'noCashSum' => 'float',
        'qrSum' => 'float',
        'prepaymentCashSum' => 'float',
        'prepaymentNoCashSum' => 'float',
        'prepaymentQrSum' => 'float',
        'advancePaymentSum' => 'float',
        'checkNumber' => 'int',
        'checkSum' => 'float',
        'documentNumber' => 'int',
        'sessionNumber' => 'int',
        'taxSystem' => 'string',
        'state' => 'array',
        'organization' => 'array',
        'organizationAccount' => 'array',
        'agent' => 'array',
        'agentAccount' => 'array',
        'store' => 'array',
        'retailStore' => 'array',
        'retailShift' => 'array',
        'customerOrder' => 'array',
        'owner' => 'array',
        'group' => 'array',
        'attributes' => 'array',
        'files' => 'object',
        'rate' => 'array',
        'positions' => 'object',
        'giftCards' => 'array',
        'cheque' => 'array',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'files' => FileListDto::class,
        'positions' => RetailDemandPositionListDto::class,
    ];

    /**
     * @param array<string, mixed> $state
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $organizationAccount
     * @param array<string, mixed> $agent
     * @param array<string, mixed> $agentAccount
     * @param array<string, mixed> $store
     * @param array<string, mixed> $retailStore
     * @param array<string, mixed> $retailShift
     * @param array<string, mixed> $customerOrder
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $group
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $rate
     * @param array<string, mixed> $giftCards
     * @param array<string, mixed> $cheque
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
        public ?bool $vatEnabled = null,
        public ?bool $vatIncluded = null,
        public ?float $vatSum = null,
        public ?float $sum = null,
        public ?float $payedSum = null,
        public ?float $cashSum = null,
        public ?float $noCashSum = null,
        public ?float $qrSum = null,
        public ?float $prepaymentCashSum = null,
        public ?float $prepaymentNoCashSum = null,
        public ?float $prepaymentQrSum = null,
        public ?float $advancePaymentSum = null,
        public ?int $checkNumber = null,
        public ?float $checkSum = null,
        public ?int $documentNumber = null,
        public ?int $sessionNumber = null,
        public ?string $taxSystem = null,
        public array $state = [],
        public array $organization = [],
        public array $organizationAccount = [],
        public array $agent = [],
        public array $agentAccount = [],
        public array $store = [],
        public array $retailStore = [],
        public array $retailShift = [],
        public array $customerOrder = [],
        public array $owner = [],
        public array $group = [],
        public array $attributes = [],
        public ?FileListDto $files = null,
        public array $rate = [],
        public ?RetailDemandPositionListDto $positions = null,
        public array $giftCards = [],
        public array $cheque = [],
        private array $additionalProperties = [],
    ) {}
}
