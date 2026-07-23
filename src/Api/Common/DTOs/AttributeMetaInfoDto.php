<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `AttributeMetaInfo` Remap 1.2.
 *
 * Хранит описание дополнительного поля: идентификатор, имя, тип, обязательность,
 * видимость и связанные metadata-ссылки.
 */
final readonly class AttributeMetaInfoDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?string $id = null,
        public ?string $name = null,
        public ?string $type = null,
        public ?bool $required = null,
        public ?bool $show = null,
        public ?string $description = null,
        public ?MetaDto $meta = null,
        public ?MetaDto $customEntityMeta = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            id: isset($data['id']) ? (string) $data['id'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
            required: isset($data['required']) ? (bool) $data['required'] : null,
            show: isset($data['show']) ? (bool) $data['show'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            customEntityMeta: isset($data['customEntityMeta']) && is_array($data['customEntityMeta'])
                ? MetaDto::fromArray($data['customEntityMeta'])
                : null,
            additionalProperties: array_diff_key($data, array_flip([
                'id',
                'name',
                'type',
                'required',
                'show',
                'description',
                'meta',
                'customEntityMeta',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'required' => $this->required,
            'show' => $this->show,
            'description' => $this->description,
            'meta' => $this->meta?->toArray(),
            'customEntityMeta' => $this->customEntityMeta?->toArray(),
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
