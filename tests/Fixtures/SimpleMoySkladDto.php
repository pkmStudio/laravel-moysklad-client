<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Tests\Fixtures;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

final readonly class SimpleMoySkladDto implements MoySkladDtoInterface
{
    public function __construct(
        public string $name,
        public ?string $article = null,
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            name: (string) ($data['name'] ?? ''),
            article: isset($data['article']) ? (string) $data['article'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'article' => $this->article,
        ], static fn (mixed $value): bool => $value !== null);
    }
}
