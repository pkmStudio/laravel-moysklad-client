<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `BonusProgram` Remap 1.2.
 *
 * Хранит бонусную программу: базовые поля скидки, теги контрагентов,
 * курсы начисления/списания, приветственные бонусы и ограничения оплаты баллами.
 */
final readonly class BonusProgramDto implements MoySkladDtoInterface
{
    /**
     * @param array<int, string> $agentTags
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $name = null,
        public ?bool $active = null,
        public ?bool $allAgents = null,
        public array $agentTags = [],
        public ?int $earnRateRoublesToPoint = null,
        public ?int $spendRatePointsToRouble = null,
        public ?int $maxPaidRatePercents = null,
        public ?bool $earnWhileRedeeming = null,
        public ?int $postponedBonusesDelayDays = null,
        public ?bool $welcomeBonusesEnabled = null,
        public ?int $welcomeBonusesValue = null,
        public ?string $welcomeBonusesMode = null,
        public ?bool $allProducts = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            active: isset($data['active']) ? (bool) $data['active'] : null,
            allAgents: isset($data['allAgents']) ? (bool) $data['allAgents'] : null,
            agentTags: self::stringList($data, 'agentTags'),
            earnRateRoublesToPoint: isset($data['earnRateRoublesToPoint']) ? (int) $data['earnRateRoublesToPoint'] : null,
            spendRatePointsToRouble: isset($data['spendRatePointsToRouble']) ? (int) $data['spendRatePointsToRouble'] : null,
            maxPaidRatePercents: isset($data['maxPaidRatePercents']) ? (int) $data['maxPaidRatePercents'] : null,
            earnWhileRedeeming: isset($data['earnWhileRedeeming']) ? (bool) $data['earnWhileRedeeming'] : null,
            postponedBonusesDelayDays: isset($data['postponedBonusesDelayDays']) ? (int) $data['postponedBonusesDelayDays'] : null,
            welcomeBonusesEnabled: isset($data['welcomeBonusesEnabled']) ? (bool) $data['welcomeBonusesEnabled'] : null,
            welcomeBonusesValue: isset($data['welcomeBonusesValue']) ? (int) $data['welcomeBonusesValue'] : null,
            welcomeBonusesMode: isset($data['welcomeBonusesMode']) ? (string) $data['welcomeBonusesMode'] : null,
            allProducts: isset($data['allProducts']) ? (bool) $data['allProducts'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'name',
                'active',
                'allAgents',
                'agentTags',
                'earnRateRoublesToPoint',
                'spendRatePointsToRouble',
                'maxPaidRatePercents',
                'earnWhileRedeeming',
                'postponedBonusesDelayDays',
                'welcomeBonusesEnabled',
                'welcomeBonusesValue',
                'welcomeBonusesMode',
                'allProducts',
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
            'active' => $this->active,
            'allAgents' => $this->allAgents,
            'agentTags' => $this->agentTags,
            'earnRateRoublesToPoint' => $this->earnRateRoublesToPoint,
            'spendRatePointsToRouble' => $this->spendRatePointsToRouble,
            'maxPaidRatePercents' => $this->maxPaidRatePercents,
            'earnWhileRedeeming' => $this->earnWhileRedeeming,
            'postponedBonusesDelayDays' => $this->postponedBonusesDelayDays,
            'welcomeBonusesEnabled' => $this->welcomeBonusesEnabled,
            'welcomeBonusesValue' => $this->welcomeBonusesValue,
            'welcomeBonusesMode' => $this->welcomeBonusesMode,
            'allProducts' => $this->allProducts,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @return array<int, string>
     */
    private static function stringList(array $data, string $key): array
    {
        if (! isset($data[$key]) || ! is_array($data[$key])) {
            return [];
        }

        return array_values(array_map(static fn (mixed $value): string => (string) $value, $data[$key]));
    }
}
