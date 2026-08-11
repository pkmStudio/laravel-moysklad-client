<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingStages\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `ProcessingStage` Remap 1.2.
 *
 * Хранит этап производства: название, описание, исполнителей, настройки
 * распределения заданий, стоимость нормо-часа, склад материалов и metadata.
 */
final readonly class ProcessingStageDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $group
     * @param array<int, array<string, mixed>> $performers
     * @param array<string, mixed> $materialStore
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
        public ?string $name = null,
        public ?string $description = null,
        public ?string $externalCode = null,
        public ?bool $archived = null,
        public ?bool $allPerformers = null,
        public ?bool $distributionRequired = null,
        public array $performers = [],
        public array $materialStore = [],
        public ?float $standardHourCost = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            owner: self::arrayValue($data, 'owner'),
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            group: self::arrayValue($data, 'group'),
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            allPerformers: isset($data['allPerformers']) ? (bool) $data['allPerformers'] : null,
            distributionRequired: isset($data['distributionRequired']) ? (bool) $data['distributionRequired'] : null,
            performers: self::arrayValue($data, 'performers'),
            materialStore: self::arrayValue($data, 'materialStore'),
            standardHourCost: isset($data['standardHourCost']) ? (float) $data['standardHourCost'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'owner',
                'shared',
                'group',
                'updated',
                'name',
                'description',
                'externalCode',
                'archived',
                'allPerformers',
                'distributionRequired',
                'performers',
                'materialStore',
                'standardHourCost',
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
            'name' => $this->name,
            'description' => $this->description,
            'externalCode' => $this->externalCode,
            'archived' => $this->archived,
            'allPerformers' => $this->allPerformers,
            'distributionRequired' => $this->distributionRequired,
            'performers' => $this->performers,
            'materialStore' => $this->materialStore,
            'standardHourCost' => $this->standardHourCost,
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
