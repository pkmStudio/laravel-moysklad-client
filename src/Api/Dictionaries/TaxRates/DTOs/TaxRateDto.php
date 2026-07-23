<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\TaxRates\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `TaxRate` Remap 1.2.
 *
 * Хранит ставку НДС: значение ставки, комментарий, признаки общего доступа
 * и архивации, владельца, отдел и metadata.
 */
final readonly class TaxRateDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $group
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public array $owner = [],
        public ?bool $shared = null,
        public array $group = [],
        public ?string $updated = null,
        public ?float $rate = null,
        public ?bool $archived = null,
        public ?string $comment = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            owner: isset($data['owner']) && is_array($data['owner']) ? $data['owner'] : [],
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            group: isset($data['group']) && is_array($data['group']) ? $data['group'] : [],
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            rate: isset($data['rate']) ? (float) $data['rate'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            comment: isset($data['comment']) ? (string) $data['comment'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'owner',
                'shared',
                'group',
                'updated',
                'rate',
                'archived',
                'comment',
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
            'shared' => $this->shared,
            'group' => $this->group,
            'updated' => $this->updated,
            'rate' => $this->rate,
            'archived' => $this->archived,
            'comment' => $this->comment,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
