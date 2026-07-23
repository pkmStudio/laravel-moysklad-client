<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Labels\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Http\MoySkladResponse;

/**
 * DTO результата запроса печати этикеток Remap 1.2.
 *
 * Хранит HTTP-статус, ссылку из заголовка `Location`, `Content-Type` и исходные заголовки ответа.
 */
final readonly class PrintLabelsResultDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, array<int, string>> $headers
     */
    public function __construct(
        public int $status,
        public ?string $location = null,
        public ?string $contentType = null,
        public array $headers = [],
    ) {}

    public static function fromResponse(MoySkladResponse $response): self
    {
        return new self(
            status: $response->status,
            location: self::firstHeader($response->headers, 'Location'),
            contentType: self::firstHeader($response->headers, 'Content-Type'),
            headers: $response->headers,
        );
    }

    public static function fromArray(array $data): static
    {
        return new static(
            status: isset($data['status']) ? (int) $data['status'] : 0,
            location: isset($data['location']) ? (string) $data['location'] : null,
            contentType: isset($data['contentType']) ? (string) $data['contentType'] : null,
            headers: isset($data['headers']) && is_array($data['headers']) ? $data['headers'] : [],
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'status' => $this->status,
            'location' => $this->location,
            'contentType' => $this->contentType,
            'headers' => $this->headers,
        ], static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @param array<string, array<int, string>> $headers
     */
    private static function firstHeader(array $headers, string $name): ?string
    {
        foreach ($headers as $header => $values) {
            if (strcasecmp($header, $name) === 0) {
                return $values[0] ?? null;
            }
        }

        return null;
    }
}
