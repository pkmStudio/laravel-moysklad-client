<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\EmissionOrders\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Documents\Common\DTOs\AbstractDocumentDto;

/**
 * DTO схемы `EmissionOrder` Remap 1.2.
 *
 * Хранит Заказ кодов маркировки: поля схемы OpenAPI, вложенные metadata/list DTO и неизвестные
 * свойства ответа без потерь.
 */
final readonly class EmissionOrderDto extends AbstractDocumentDto
{
    protected const array FIELD_TYPES = [
        'meta' => 'object',
        'id' => 'string',
        'accountId' => 'string',
        'created' => 'string',
        'description' => 'string',
        'documentState' => 'string',
        'emissionType' => 'string',
        'externalCode' => 'string',
        'group' => 'array',
        'moment' => 'string',
        'name' => 'string',
        'organization' => 'array',
        'owner' => 'array',
        'positions' => 'object',
        'printed' => 'bool',
        'productionTasks' => 'array',
        'published' => 'bool',
        'shared' => 'bool',
        'state' => 'array',
        'trackingType' => 'string',
        'updated' => 'string',
    ];

    protected const array FIELD_CASTS = [
        'meta' => MetaDto::class,
        'positions' => EmissionOrderPositionListDto::class,
    ];

    /**
     * @param array<string, mixed> $group
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $productionTasks
     * @param array<string, mixed> $state
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $created = null,
        public ?string $description = null,
        public ?string $documentState = null,
        public ?string $emissionType = null,
        public ?string $externalCode = null,
        public array $group = [],
        public ?string $moment = null,
        public ?string $name = null,
        public array $organization = [],
        public array $owner = [],
        public ?EmissionOrderPositionListDto $positions = null,
        public ?bool $printed = null,
        public array $productionTasks = [],
        public ?bool $published = null,
        public ?bool $shared = null,
        public array $state = [],
        public ?string $trackingType = null,
        public ?string $updated = null,
        private array $additionalProperties = [],
    ) {}
}
