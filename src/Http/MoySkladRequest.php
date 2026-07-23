<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Enums\MoySkladResponseMode;

/**
 * Универсальное описание HTTP-запроса к МойСклад.
 *
 * Request хранит DTO payload. Транспорт сериализует DTO в JSON-ready структуру только перед
 * отправкой HTTP-запроса.
 */
final readonly class MoySkladRequest
{
    /**
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    public string $method;

    /**
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    public function __construct(
        string $method,
        public string $uri,
        public array $query = [],
        public MoySkladDtoInterface|MoySkladDtoCollection|null $payload = null,
        public array $headers = [],
        public MoySkladResponseMode $responseMode = MoySkladResponseMode::Json,
    ) {
        $this->method = strtoupper($method);
    }

    /**
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    public static function get(
        string $uri,
        array $query = [],
        array $headers = [],
        MoySkladResponseMode $responseMode = MoySkladResponseMode::Json,
    ): self {
        return new self('GET', $uri, $query, null, $headers, $responseMode);
    }

    /**
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    public static function post(
        string $uri,
        MoySkladDtoInterface|MoySkladDtoCollection|null $payload = null,
        array $query = [],
        array $headers = [],
        MoySkladResponseMode $responseMode = MoySkladResponseMode::Json,
    ): self {
        return new self('POST', $uri, $query, $payload, $headers, $responseMode);
    }

    /**
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    public static function put(
        string $uri,
        MoySkladDtoInterface|MoySkladDtoCollection|null $payload = null,
        array $query = [],
        array $headers = [],
        MoySkladResponseMode $responseMode = MoySkladResponseMode::Json,
    ): self {
        return new self('PUT', $uri, $query, $payload, $headers, $responseMode);
    }

    /**
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    public static function patch(
        string $uri,
        MoySkladDtoInterface|MoySkladDtoCollection|null $payload = null,
        array $query = [],
        array $headers = [],
        MoySkladResponseMode $responseMode = MoySkladResponseMode::Json,
    ): self {
        return new self('PATCH', $uri, $query, $payload, $headers, $responseMode);
    }

    /**
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    public static function delete(
        string $uri,
        array $query = [],
        array $headers = [],
        MoySkladResponseMode $responseMode = MoySkladResponseMode::Empty,
    ): self {
        return new self('DELETE', $uri, $query, null, $headers, $responseMode);
    }

    /**
     * @return array<mixed>
     */
    public function jsonPayload(): array
    {
        return (new MoySkladPayloadSerializer)->serialize($this->payload);
    }
}
