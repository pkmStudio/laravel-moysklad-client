<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use Illuminate\Support\Facades\Log;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\RawMoySkladPayload;
use PkmStudio\MoySkladClient\Enums\MoySkladResponseMode;

/**
 * No-op клиент МойСклад для dev/test окружений.
 *
 * Активируется через `moysklad-client.enabled = false` (`MOYSKLAD_ENABLED=false` в .env).
 * Все методы логируют вызов и возвращают пустые данные без обращения к сети.
 */
class NullMoySkladClient implements MoySkladClientInterface
{
    public function send(MoySkladRequest $request): MoySkladResponse
    {
        $this->log($request->method, $request->uri);

        return new MoySkladResponse(
            status: 204,
            mode: $request->responseMode === MoySkladResponseMode::Json
                ? MoySkladResponseMode::Empty
                : $request->responseMode,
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

    private function log(string $method, string $uri): void
    {
        Log::debug("MoySkladClient [disabled]: {$method} {$uri} подавлен (NullMoySkladClient).");
    }
}
