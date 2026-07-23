<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO списка бонусных программ Remap 1.2.
 *
 * Хранит context ответа, постраничную метаинформацию и коллекцию бонусных программ в `rows`.
 *
 * @property-read MoySkladDtoCollection<BonusProgramDto> $rows
 */
final readonly class BonusProgramListDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $context
     * @param MoySkladDtoCollection<BonusProgramDto> $rows
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public array $context = [],
        public ?MetaListDto $meta = null,
        public MoySkladDtoCollection $rows = new MoySkladDtoCollection,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            context: isset($data['context']) && is_array($data['context']) ? $data['context'] : [],
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaListDto::fromArray($data['meta']) : null,
            rows: MoySkladDtoCollection::fromRows(
                BonusProgramDto::class,
                isset($data['rows']) && is_array($data['rows']) ? $data['rows'] : [],
            ),
            additionalProperties: array_diff_key($data, array_flip(['context', 'meta', 'rows'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'context' => $this->context,
            'meta' => $this->meta?->toArray(),
            'rows' => $this->rows->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
