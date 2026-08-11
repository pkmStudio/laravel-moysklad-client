<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ProcessingPlans\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `ProcessingPlanStage` Remap 1.2.
 *
 * Хранит этап техкарты: учет нормо-часов, стоимость, оплату труда, нормо-часы,
 * позицию техпроцесса и metadata.
 */
final readonly class ProcessingPlanStageDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $processingProcessPosition
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?bool $enableHourAccounting = null,
        public ?float $cost = null,
        public ?float $labourCost = null,
        public ?float $standardHour = null,
        public ?float $standardHourCost = null,
        public array $processingProcessPosition = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            enableHourAccounting: isset($data['enableHourAccounting']) ? (bool) $data['enableHourAccounting'] : null,
            cost: isset($data['cost']) ? (float) $data['cost'] : null,
            labourCost: isset($data['labourCost']) ? (float) $data['labourCost'] : null,
            standardHour: isset($data['standardHour']) ? (float) $data['standardHour'] : null,
            standardHourCost: isset($data['standardHourCost']) ? (float) $data['standardHourCost'] : null,
            processingProcessPosition: self::arrayValue($data, 'processingProcessPosition'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'enableHourAccounting',
                'cost',
                'labourCost',
                'standardHour',
                'standardHourCost',
                'processingProcessPosition',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'enableHourAccounting' => $this->enableHourAccounting,
            'cost' => $this->cost,
            'labourCost' => $this->labourCost,
            'standardHour' => $this->standardHour,
            'standardHourCost' => $this->standardHourCost,
            'processingProcessPosition' => $this->processingProcessPosition,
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
