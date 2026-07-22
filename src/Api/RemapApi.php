<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api;

use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\DTOs\RawMoySkladPayload;
use PkmStudio\MoySkladClient\Enums\MoySkladResponseMode;
use PkmStudio\MoySkladClient\Exceptions\MoySkladRouteException;
use PkmStudio\MoySkladClient\Generated\OpenApiRouteCatalog;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;
use PkmStudio\MoySkladClient\Http\MoySkladResponse;

/**
 * Универсальный доступ ко всем маршрутам Remap 1.2 из OpenAPI-спецификации.
 *
 * Typed Api/* классы остаются удобным фасадом для частых сценариев, а этот класс закрывает полный
 * route surface без ожидания ручного DTO для каждого endpoint.
 */
final readonly class RemapApi
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Выполняет маршрут по OpenAPI operationId.
     *
     * @param  array<string, scalar|null>  $path
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     * @return array<string, mixed>
     */
    public function operation(
        string $operationId,
        array $path = [],
        array $query = [],
        array|MoySkladDtoInterface|MoySkladDtoCollection|null $payload = null,
        array $headers = [],
        MoySkladResponseMode $responseMode = MoySkladResponseMode::Json,
    ): array {
        $response = $this->sendOperation($operationId, $path, $query, $payload, $headers, $responseMode);

        return $response->array();
    }

    /**
     * Выполняет маршрут по HTTP-методу и OpenAPI path template.
     *
     * @param  array<string, scalar|null>  $path
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     * @return array<string, mixed>
     */
    public function route(
        string $method,
        string $pathTemplate,
        array $path = [],
        array $query = [],
        array|MoySkladDtoInterface|MoySkladDtoCollection|null $payload = null,
        array $headers = [],
        MoySkladResponseMode $responseMode = MoySkladResponseMode::Json,
    ): array {
        $response = $this->sendRoute($method, $pathTemplate, $path, $query, $payload, $headers, $responseMode);

        return $response->array();
    }

    /**
     * @param  array<string, scalar|null>  $path
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    public function sendOperation(
        string $operationId,
        array $path = [],
        array $query = [],
        array|MoySkladDtoInterface|MoySkladDtoCollection|null $payload = null,
        array $headers = [],
        MoySkladResponseMode $responseMode = MoySkladResponseMode::Json,
    ): MoySkladResponse {
        $operation = $this->findOperation($operationId);

        return $this->send($operation, $path, $query, $payload, $headers, $responseMode);
    }

    /**
     * @param  array<string, scalar|null>  $path
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    public function sendRoute(
        string $method,
        string $pathTemplate,
        array $path = [],
        array $query = [],
        array|MoySkladDtoInterface|MoySkladDtoCollection|null $payload = null,
        array $headers = [],
        MoySkladResponseMode $responseMode = MoySkladResponseMode::Json,
    ): MoySkladResponse {
        $operationId = OpenApiRouteCatalog::pathIndex()[strtoupper($method).' '.trim($pathTemplate, '/')] ?? null;

        if ($operationId === null) {
            throw MoySkladRouteException::unknownRoute(strtoupper($method), trim($pathTemplate, '/'));
        }

        return $this->sendOperation($operationId, $path, $query, $payload, $headers, $responseMode);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function operations(): array
    {
        return OpenApiRouteCatalog::operations();
    }

    /**
     * @return array<string, mixed>
     */
    public function findOperation(string $operationId): array
    {
        return OpenApiRouteCatalog::operations()[$operationId]
            ?? throw MoySkladRouteException::unknownOperation($operationId);
    }

    /**
     * @param  array<string, mixed>  $operation
     * @param  array<string, scalar|null>  $path
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     */
    private function send(
        array $operation,
        array $path,
        array $query,
        array|MoySkladDtoInterface|MoySkladDtoCollection|null $payload,
        array $headers,
        MoySkladResponseMode $responseMode,
    ): MoySkladResponse {
        $request = new MoySkladRequest(
            method: $operation['method'],
            uri: $this->uri($operation, $path),
            query: $this->query($query),
            payload: $this->payload($payload),
            headers: $headers,
            responseMode: $responseMode,
        );

        return $this->client->send($request);
    }

    /**
     * @param  array<string, mixed>  $operation
     * @param  array<string, scalar|null>  $path
     */
    private function uri(array $operation, array $path): string
    {
        $uri = $operation['path'];

        foreach ($operation['pathParameters'] as $parameter) {
            if (! array_key_exists($parameter, $path) || $path[$parameter] === null || $path[$parameter] === '') {
                throw MoySkladRouteException::missingPathParameter($operation['operationId'], $parameter);
            }

            $uri = str_replace('{'.$parameter.'}', rawurlencode((string) $path[$parameter]), $uri);
        }

        return $uri;
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    private function query(array $query): array
    {
        return array_filter($query, static fn (mixed $value): bool => $value !== null && $value !== '');
    }

    private function payload(
        array|MoySkladDtoInterface|MoySkladDtoCollection|null $payload,
    ): MoySkladDtoInterface|MoySkladDtoCollection|null {
        if (is_array($payload)) {
            return $payload === [] ? null : RawMoySkladPayload::fromArray($payload);
        }

        return $payload;
    }
}
