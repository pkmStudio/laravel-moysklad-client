<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Http;

use Illuminate\Cache\TaggableStore;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;
use PkmStudio\MoySkladClient\Contracts\MoySkladCacheRepositoryInterface;
use PkmStudio\MoySkladClient\Enums\MoySkladResponseMode;

class MoySkladCacheRepository implements MoySkladCacheRepositoryInterface
{
    public function enabled(): bool
    {
        return (bool) config('moysklad-client.cache.enabled', false);
    }

    public function shouldCache(MoySkladRequest $request): bool
    {
        return $this->enabled()
            && $request->method === 'GET'
            && $request->responseMode === MoySkladResponseMode::Json;
    }

    public function get(MoySkladRequest $request): ?MoySkladResponse
    {
        if (! $this->shouldCache($request)) {
            return null;
        }

        $cached = $this->store($request)->get($this->key($request));

        if (! is_array($cached)) {
            return null;
        }

        return new MoySkladResponse(
            status: (int) ($cached['status'] ?? 200),
            headers: is_array($cached['headers'] ?? null) ? $cached['headers'] : [],
            json: is_array($cached['json'] ?? null) ? $cached['json'] : [],
            body: is_string($cached['body'] ?? null) ? $cached['body'] : '',
            mode: MoySkladResponseMode::Json,
            fromCache: true,
        );
    }

    public function put(MoySkladRequest $request, MoySkladResponse $response): void
    {
        if (! $this->shouldCache($request)) {
            return;
        }

        $this->store($request)->put($this->key($request), [
            'status' => $response->status,
            'headers' => $response->headers,
            'json' => $response->json,
            'body' => $response->body,
        ], $this->ttl($request));
    }

    public function invalidateFor(MoySkladRequest $request): void
    {
        if (! $this->enabled() || $request->method === 'GET') {
            return;
        }

        $store = $this->repository();
        if (! $this->supportsTags($store)) {
            return;
        }

        $store->tags($this->tags($request))->flush();
    }

    private function ttl(MoySkladRequest $request): int
    {
        $ttl = (array) config('moysklad-client.cache.ttl', []);

        foreach ($this->ttlCandidates($request) as $candidate) {
            if (isset($ttl[$candidate])) {
                return (int) $ttl[$candidate];
            }
        }

        return (int) config('moysklad-client.cache.default_ttl', 300);
    }

    /**
     * @return array<int, string>
     */
    private function ttlCandidates(MoySkladRequest $request): array
    {
        $path = trim($request->uri, '/');
        $segments = explode('/', $path);

        return array_values(array_filter([
            $path,
            isset($segments[0], $segments[1]) ? "{$segments[0]}/{$segments[1]}" : null,
        ]));
    }

    private function store(MoySkladRequest $request): Repository
    {
        $store = $this->repository();

        if ($this->supportsTags($store)) {
            return $store->tags($this->tags($request));
        }

        return $store;
    }

    private function repository(): Repository
    {
        $store = config('moysklad-client.cache.store');

        return $store ? Cache::store((string) $store) : Cache::store();
    }

    /**
     * @return array<int, string>
     */
    private function tags(MoySkladRequest $request): array
    {
        $segments = explode('/', trim($request->uri, '/'));
        $entityTag = isset($segments[0], $segments[1]) ? "{$segments[0]}:{$segments[1]}" : trim($request->uri, '/');

        return [
            $this->prefix().':account:'.$this->accountHash(),
            $this->prefix().':'.$entityTag,
        ];
    }

    private function key(MoySkladRequest $request): string
    {
        $query = $request->query;
        ksort($query);

        return $this->prefix().':request:'.hash('sha256', json_encode([
            'account' => $this->accountHash(),
            'method' => $request->method,
            'uri' => trim($request->uri, '/'),
            'query' => $query,
            'mode' => $request->responseMode->value,
        ], JSON_THROW_ON_ERROR));
    }

    private function accountHash(): string
    {
        return substr(hash('sha256', (string) config('moysklad-client.token', '')), 0, 16);
    }

    private function prefix(): string
    {
        return trim((string) config('moysklad-client.cache.prefix', 'moysklad-client'), ':');
    }

    private function supportsTags(Repository $store): bool
    {
        return method_exists($store, 'getStore') && $store->getStore() instanceof TaggableStore;
    }
}
