<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Tests\Fixtures;

use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;

/**
 * Фейковый клиент МойСклад для тестов Endpoint-классов — не ходит в сеть, отвечает
 * заранее заданными ответами по методу+URI и записывает все вызовы для проверки.
 */
final class FakeMoySkladClient implements MoySkladClientInterface
{
    /** @var array<int, array{method: string, uri: string, payload: array<string, mixed>}> */
    public array $calls = [];

    /** @var array<string, array<string, mixed>> */
    private array $responses = [];

    /**
     * Задаёт ответ, который вернётся на следующий вызов данного метода+URI.
     *
     * @param  array<string, mixed>  $response
     */
    public function willRespond(string $method, string $uri, array $response): void
    {
        $this->responses[$method.' '.$uri] = $response;
    }

    public function get(string $uri, array $query = []): array
    {
        $this->calls[] = ['method' => 'GET', 'uri' => $uri, 'payload' => $query];

        return $this->responses['GET '.$uri] ?? [];
    }

    public function post(string $uri, array $data = []): array
    {
        $this->calls[] = ['method' => 'POST', 'uri' => $uri, 'payload' => $data];

        return $this->responses['POST '.$uri] ?? $data;
    }

    public function put(string $uri, array $data = []): array
    {
        $this->calls[] = ['method' => 'PUT', 'uri' => $uri, 'payload' => $data];

        return $this->responses['PUT '.$uri] ?? $data;
    }

    public function patch(string $uri, array $data = []): array
    {
        $this->calls[] = ['method' => 'PATCH', 'uri' => $uri, 'payload' => $data];

        return $this->responses['PATCH '.$uri] ?? $data;
    }

    public function delete(string $uri): void
    {
        $this->calls[] = ['method' => 'DELETE', 'uri' => $uri, 'payload' => []];
    }
}
