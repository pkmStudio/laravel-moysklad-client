<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Common\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * Базовый DTO списка документов Remap 1.2.
 *
 * Хранит постраничную meta-информацию и typed collection строк документа
 * в `rows`.
 */
abstract readonly class AbstractDocumentListDto implements MoySkladDtoInterface
{
    /** @var class-string<MoySkladDtoInterface> */
    protected const string ROW_CLASS = AbstractDocumentDto::class;

    /**
     * @param MoySkladDtoCollection<MoySkladDtoInterface> $rows
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaListDto $meta = null,
        public MoySkladDtoCollection $rows = new MoySkladDtoCollection,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaListDto::fromArray($data['meta']) : null,
            rows: MoySkladDtoCollection::fromRows(
                static::ROW_CLASS,
                isset($data['rows']) && is_array($data['rows']) ? $data['rows'] : [],
            ),
            additionalProperties: array_diff_key($data, array_flip(['meta', 'rows'])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'rows' => $this->rows->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
