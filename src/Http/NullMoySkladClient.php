<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use Illuminate\Support\Facades\Log;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;

/**
 * No-op клиент МойСклад для dev/test окружений.
 *
 * Активируется через `moysklad-client.enabled = false` (`MOYSKLAD_ENABLED=false` в .env).
 * Все методы логируют вызов и возвращают пустые данные без обращения к сети.
 */
class NullMoySkladClient implements MoySkladClientInterface
{
    public function get(string $uri, array $query = []): array
    {
        $this->log('GET', $uri);

        return [];
    }

    public function post(string $uri, array $data = []): array
    {
        $this->log('POST', $uri);

        return [];
    }

    public function put(string $uri, array $data = []): array
    {
        $this->log('PUT', $uri);

        return [];
    }

    public function patch(string $uri, array $data = []): array
    {
        $this->log('PATCH', $uri);

        return [];
    }

    public function delete(string $uri): void
    {
        $this->log('DELETE', $uri);
    }

    private function log(string $method, string $uri): void
    {
        Log::debug("MoySkladClient [disabled]: {$method} {$uri} подавлен (NullMoySkladClient).");
    }
}
