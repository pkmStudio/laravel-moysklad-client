<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use PkmStudio\MoySkladClient\Enums\MoySkladResponseMode;

/**
 * Универсальное описание HTTP-запроса к МойСклад.
 *
 * Старые методы клиента (`get/post/put/patch/delete`) строятся поверх этого объекта, а новые
 * endpoint'ы смогут передавать query/header/response-mode без расширения сигнатур транспорта.
 */
final readonly class MoySkladRequest
{
    /**
     * @param  array<string, mixed>  $query
     * @param  array<string, mixed>  $json
     * @param  array<string, string>  $headers
     */
    public string $method;

    /**
     * @param  array<string, mixed>  $query
     * @param  array<string, mixed>  $json
     * @param  array<string, string>  $headers
     */
    public function __construct(
        string $method,
        public string $uri,
        public array $query = [],
        public array $json = [],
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
        return new self('GET', $uri, $query, [], $headers, $responseMode);
    }

    /**
     * @param  array<string, mixed>  $json
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    public static function post(
        string $uri,
        array $json = [],
        array $query = [],
        array $headers = [],
        MoySkladResponseMode $responseMode = MoySkladResponseMode::Json,
    ): self {
        return new self('POST', $uri, $query, $json, $headers, $responseMode);
    }

    /**
     * @param  array<string, mixed>  $json
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    public static function put(
        string $uri,
        array $json = [],
        array $query = [],
        array $headers = [],
        MoySkladResponseMode $responseMode = MoySkladResponseMode::Json,
    ): self {
        return new self('PUT', $uri, $query, $json, $headers, $responseMode);
    }

    /**
     * @param  array<string, mixed>  $json
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    public static function patch(
        string $uri,
        array $json = [],
        array $query = [],
        array $headers = [],
        MoySkladResponseMode $responseMode = MoySkladResponseMode::Json,
    ): self {
        return new self('PATCH', $uri, $query, $json, $headers, $responseMode);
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
        return new self('DELETE', $uri, $query, [], $headers, $responseMode);
    }
}
