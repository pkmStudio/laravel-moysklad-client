<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Contract` Remap 1.2.
 *
 * Хранит договор: номер, дату, сумму, тип договора, вознаграждение, статусы,
 * контрагентов, счета, валютный курс, доп. поля и metadata.
 */
final readonly class ContractDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $group
     * @param array<string, mixed> $ownAgent
     * @param array<string, mixed> $agent
     * @param array<string, mixed> $state
     * @param array<string, mixed> $organizationAccount
     * @param array<string, mixed> $agentAccount
     * @param array<string, mixed> $rate
     * @param array<int, array<string, mixed>> $attributes
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?bool $archived = null,
        public ?string $moment = null,
        public ?int $sum = null,
        public ?string $contractType = null,
        public ?string $rewardType = null,
        public ?int $rewardPercent = null,
        public ?bool $shared = null,
        public ?bool $printed = null,
        public ?bool $published = null,
        public ?string $updated = null,
        public array $owner = [],
        public array $group = [],
        public array $ownAgent = [],
        public array $agent = [],
        public array $state = [],
        public array $organizationAccount = [],
        public array $agentAccount = [],
        public array $rate = [],
        public array $attributes = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            moment: isset($data['moment']) ? (string) $data['moment'] : null,
            sum: isset($data['sum']) ? (int) $data['sum'] : null,
            contractType: isset($data['contractType']) ? (string) $data['contractType'] : null,
            rewardType: isset($data['rewardType']) ? (string) $data['rewardType'] : null,
            rewardPercent: isset($data['rewardPercent']) ? (int) $data['rewardPercent'] : null,
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            printed: isset($data['printed']) ? (bool) $data['printed'] : null,
            published: isset($data['published']) ? (bool) $data['published'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            owner: self::arrayValue($data, 'owner'),
            group: self::arrayValue($data, 'group'),
            ownAgent: self::arrayValue($data, 'ownAgent'),
            agent: self::arrayValue($data, 'agent'),
            state: self::arrayValue($data, 'state'),
            organizationAccount: self::arrayValue($data, 'organizationAccount'),
            agentAccount: self::arrayValue($data, 'agentAccount'),
            rate: self::arrayValue($data, 'rate'),
            attributes: self::arrayValue($data, 'attributes'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'name',
                'description',
                'code',
                'externalCode',
                'archived',
                'moment',
                'sum',
                'contractType',
                'rewardType',
                'rewardPercent',
                'shared',
                'printed',
                'published',
                'updated',
                'owner',
                'group',
                'ownAgent',
                'agent',
                'state',
                'organizationAccount',
                'agentAccount',
                'rate',
                'attributes',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'name' => $this->name,
            'description' => $this->description,
            'code' => $this->code,
            'externalCode' => $this->externalCode,
            'archived' => $this->archived,
            'moment' => $this->moment,
            'sum' => $this->sum,
            'contractType' => $this->contractType,
            'rewardType' => $this->rewardType,
            'rewardPercent' => $this->rewardPercent,
            'shared' => $this->shared,
            'printed' => $this->printed,
            'published' => $this->published,
            'updated' => $this->updated,
            'owner' => $this->owner,
            'group' => $this->group,
            'ownAgent' => $this->ownAgent,
            'agent' => $this->agent,
            'state' => $this->state,
            'organizationAccount' => $this->organizationAccount,
            'agentAccount' => $this->agentAccount,
            'rate' => $this->rate,
            'attributes' => $this->attributes,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @return array<mixed>
     */
    private static function arrayValue(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];
    }
}
