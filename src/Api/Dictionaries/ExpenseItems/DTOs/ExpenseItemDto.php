<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\ExpenseItems\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `ExpenseItem` Remap 1.2.
 *
 * Хранит статью расходов: имя, описание, код, внешний код, дату обновления и metadata.
 */
final readonly class ExpenseItemDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $code = null,
        public ?string $description = null,
        public ?string $externalCode = null,
        public ?string $name = null,
        public ?string $updated = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'code',
                'description',
                'externalCode',
                'name',
                'updated',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'code' => $this->code,
            'description' => $this->description,
            'externalCode' => $this->externalCode,
            'name' => $this->name,
            'updated' => $this->updated,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
