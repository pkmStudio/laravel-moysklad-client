<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

final readonly class ProductDto implements MoySkladDtoInterface
{
    /**
     * @param  array<string, mixed>  $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $name = null,
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?string $article = null,
        public ?bool $archived = null,
        public ?string $description = null,
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            article: isset($data['article']) ? (string) $data['article'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'name',
                'code',
                'externalCode',
                'article',
                'archived',
                'description',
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
            'code' => $this->code,
            'externalCode' => $this->externalCode,
            'article' => $this->article,
            'archived' => $this->archived,
            'description' => $this->description,
        ]), static fn (mixed $value): bool => $value !== null);
    }
}
