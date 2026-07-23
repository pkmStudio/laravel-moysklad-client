<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Tests\Fixtures;

use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\RawMoySkladPayload;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;
use PkmStudio\MoySkladClient\Http\MoySkladResponse;

/**
 * Фейковый клиент МойСклад для тестов Endpoint-классов — не ходит в сеть, отвечает
 * заранее заданными ответами по методу+URI и записывает все вызовы для проверки.
 */
final class FakeMoySkladClient implements MoySkladClientInterface
{
    /** @var array<int, array{method: string, uri: string, payload: array<string, mixed>}> */
    public array $calls = [];

    /** @var array<int, \PkmStudio\MoySkladClient\Enums\MoySkladResponseMode> */
    public array $responseModes = [];

    /** @var array<string, array<string, mixed>> */
    private array $responses = [];

    /** @var array<string, array{status: int, headers: array<string, array<int, string>>, json: array<string, mixed>, body: string}> */
    private array $normalizedResponses = [];

    /**
     * Задаёт ответ, который вернётся на следующий вызов данного метода+URI.
     *
     * @param  array<string, mixed>  $response
     */
    public function willRespond(string $method, string $uri, array $response): void
    {
        $this->responses[$method.' '.$uri] = $response;
    }

    /**
     * Задаёт нормализованный ответ транспорта со статусом, заголовками и телом.
     *
     * @param array<string, array<int, string>> $headers
     * @param array<string, mixed> $json
     */
    public function willRespondWith(
        string $method,
        string $uri,
        int $status = 200,
        array $headers = [],
        array $json = [],
        string $body = '',
    ): void {
        $this->normalizedResponses[$method.' '.$uri] = compact('status', 'headers', 'json', 'body');
    }

    public function send(MoySkladRequest $request): MoySkladResponse
    {
        $jsonPayload = $request->jsonPayload();
        $payload = $jsonPayload !== [] ? $jsonPayload : $request->query;

        $this->calls[] = ['method' => $request->method, 'uri' => $request->uri, 'payload' => $payload];
        $this->responseModes[] = $request->responseMode;

        if (isset($this->normalizedResponses[$request->method.' '.$request->uri])) {
            $response = $this->normalizedResponses[$request->method.' '.$request->uri];

            return new MoySkladResponse(
                status: $response['status'],
                headers: $response['headers'],
                json: $response['json'],
                body: $response['body'],
                mode: $request->responseMode,
            );
        }

        return new MoySkladResponse(
            status: 200,
            json: $this->responses[$request->method.' '.$request->uri] ?? $payload,
            mode: $request->responseMode,
        );
    }

    /**
     * @deprecated Используйте send(MoySkladRequest $request) и DTO-first group API-классы.
     */
    public function get(string $uri, array $query = []): array
    {
        return $this->send(MoySkladRequest::get($uri, $query))->array();
    }

    /**
     * @deprecated Используйте send(MoySkladRequest $request) и DTO-first group API-классы.
     */
    public function post(string $uri, array $data = []): array
    {
        return $this->send(MoySkladRequest::post($uri, RawMoySkladPayload::fromArray($data)))->array();
    }

    /**
     * @deprecated Используйте send(MoySkladRequest $request) и DTO-first group API-классы.
     */
    public function put(string $uri, array $data = []): array
    {
        return $this->send(MoySkladRequest::put($uri, RawMoySkladPayload::fromArray($data)))->array();
    }

    /**
     * @deprecated Используйте send(MoySkladRequest $request) и DTO-first group API-классы.
     */
    public function patch(string $uri, array $data = []): array
    {
        return $this->send(MoySkladRequest::patch($uri, RawMoySkladPayload::fromArray($data)))->array();
    }

    /**
     * @deprecated Используйте send(MoySkladRequest $request) и DTO-first group API-классы.
     */
    public function delete(string $uri, array $query = []): void
    {
        $this->send(MoySkladRequest::delete($uri, $query));
    }
}
