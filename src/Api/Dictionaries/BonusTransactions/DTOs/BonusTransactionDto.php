<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\BonusTransactions\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `BonusTransaction` Remap 1.2.
 *
 * Хранит бонусную операцию: участника, бонусную программу, документ-основание,
 * баллы, тип/статус операции, даты проведения и поля совместного доступа.
 */
final readonly class BonusTransactionDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $agent
     * @param array<string, mixed> $group
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $parentDocument
     * @param array<string, mixed> $bonusProgram
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $owner = [],
        public array $agent = [],
        public array $group = [],
        public array $organization = [],
        public array $parentDocument = [],
        public ?bool $applicable = null,
        public array $bonusProgram = [],
        public ?int $bonusValue = null,
        public ?string $transactionType = null,
        public ?string $transactionStatus = null,
        public ?string $categoryType = null,
        public ?string $code = null,
        public ?string $name = null,
        public ?string $externalCode = null,
        public ?string $description = null,
        public ?string $moment = null,
        public ?string $created = null,
        public ?string $updated = null,
        public ?string $executionDate = null,
        public ?bool $shared = null,
        public ?string $updatedBy = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            owner: self::arrayValue($data, 'owner'),
            agent: self::arrayValue($data, 'agent'),
            group: self::arrayValue($data, 'group'),
            organization: self::arrayValue($data, 'organization'),
            parentDocument: self::arrayValue($data, 'parentDocument'),
            applicable: isset($data['applicable']) ? (bool) $data['applicable'] : null,
            bonusProgram: self::arrayValue($data, 'bonusProgram'),
            bonusValue: isset($data['bonusValue']) ? (int) $data['bonusValue'] : null,
            transactionType: isset($data['transactionType']) ? (string) $data['transactionType'] : null,
            transactionStatus: isset($data['transactionStatus']) ? (string) $data['transactionStatus'] : null,
            categoryType: isset($data['categoryType']) ? (string) $data['categoryType'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            moment: isset($data['moment']) ? (string) $data['moment'] : null,
            created: isset($data['created']) ? (string) $data['created'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            executionDate: isset($data['executionDate']) ? (string) $data['executionDate'] : null,
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            updatedBy: isset($data['updatedBy']) ? (string) $data['updatedBy'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'owner',
                'agent',
                'group',
                'organization',
                'parentDocument',
                'applicable',
                'bonusProgram',
                'bonusValue',
                'transactionType',
                'transactionStatus',
                'categoryType',
                'code',
                'name',
                'externalCode',
                'description',
                'moment',
                'created',
                'updated',
                'executionDate',
                'shared',
                'updatedBy',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'owner' => $this->owner,
            'agent' => $this->agent,
            'group' => $this->group,
            'organization' => $this->organization,
            'parentDocument' => $this->parentDocument,
            'applicable' => $this->applicable,
            'bonusProgram' => $this->bonusProgram,
            'bonusValue' => $this->bonusValue,
            'transactionType' => $this->transactionType,
            'transactionStatus' => $this->transactionStatus,
            'categoryType' => $this->categoryType,
            'code' => $this->code,
            'name' => $this->name,
            'externalCode' => $this->externalCode,
            'description' => $this->description,
            'moment' => $this->moment,
            'created' => $this->created,
            'updated' => $this->updated,
            'executionDate' => $this->executionDate,
            'shared' => $this->shared,
            'updatedBy' => $this->updatedBy,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @return array<string, mixed>
     */
    private static function arrayValue(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];
    }
}
