<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redis;
use PkmStudio\MoySkladClient\Contracts\MoySkladNotifierInterface;
use PkmStudio\MoySkladClient\Enums\MoySkladResponseMode;
use PkmStudio\MoySkladClient\Exceptions\MoySkladException;
use PkmStudio\MoySkladClient\Dto\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Http\MoySkladCircuitBreaker;
use PkmStudio\MoySkladClient\Http\MoySkladHttpClient;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;
use PkmStudio\MoySkladClient\Tests\Fixtures\SimpleMoySkladDto;

beforeEach(function () {
    Cache::flush();

    $this->notifier = Mockery::mock(MoySkladNotifierInterface::class)->shouldIgnoreMissing();
    $this->client = new MoySkladHttpClient(new MoySkladCircuitBreaker($this->notifier));
});

it('executes a universal request and returns normalized response details', function () {
    fakeRedisThrottle();
    Http::fake(['*' => Http::response(['id' => 'p-1'], 200, ['X-Test' => 'ok'])]);

    $response = $this->client->send(MoySkladRequest::get(
        'entity/product',
        ['limit' => 10],
        ['X-Custom' => 'yes'],
    ));

    expect($response->status)->toBe(200);
    expect($response->json)->toBe(['id' => 'p-1']);
    expect($response->headers['X-Test'][0] ?? null)->toBe('ok');

    Http::assertSent(function ($request) {
        return $request->hasHeader('X-Custom', 'yes')
            && str_contains($request->url(), 'limit=10');
    });
});

it('supports query parameters on delete requests', function () {
    fakeRedisThrottle();
    Http::fake(['*' => Http::response([], 200)]);

    $this->client->delete('entity/product/delete', ['async' => 'true']);

    Http::assertSent(function ($request) {
        return $request->method() === 'DELETE'
            && str_contains($request->url(), 'async=true');
    });
});

it('keeps raw body for binary response mode', function () {
    fakeRedisThrottle();
    Http::fake(['*' => Http::response('file-bytes', 200, ['Content-Type' => 'application/octet-stream'])]);

    $response = $this->client->send(MoySkladRequest::get(
        'entity/product/p-1/files/f-1',
        responseMode: MoySkladResponseMode::Binary,
    ));

    expect($response->array())->toBe([]);
    expect($response->body)->toBe('file-bytes');
    expect($response->mode)->toBe(MoySkladResponseMode::Binary);
});

it('rejects payload arrays with more than the configured maximum number of items', function () {
    fakeRedisThrottle();
    config(['moysklad-client.payload.max_array_items' => 2]);
    Http::fake(['*' => Http::response(['should' => 'not be sent'], 200)]);

    expect(fn () => $this->client->post('entity/product/batch', [
        ['name' => 'one'],
        ['name' => 'two'],
        ['name' => 'three'],
    ]))->toThrow(MoySkladException::class, 'payload содержит массив из 3 элементов');

    Http::assertNothingSent();
});

it('rejects payloads larger than the configured byte limit', function () {
    fakeRedisThrottle();
    config(['moysklad-client.payload.max_bytes' => 20]);
    Http::fake(['*' => Http::response(['should' => 'not be sent'], 200)]);

    expect(fn () => $this->client->post('entity/product', [
        'name' => str_repeat('x', 50),
    ]))->toThrow(MoySkladException::class, 'payload занимает');

    Http::assertNothingSent();
});

it('wraps requests in account and user concurrency funnels', function () {
    $builder = new class
    {
        public function allow($n)
        {
            return $this;
        }

        public function every($n)
        {
            return $this;
        }

        public function limit($n)
        {
            return $this;
        }

        public function block($n)
        {
            return $this;
        }

        public function then(callable $success, callable $failure)
        {
            return $success();
        }
    };

    $tokenHash = substr(hash('sha256', 'test-token'), 0, 16);

    Redis::shouldReceive('throttle')->once()->with('moysklad-client.rate')->andReturn($builder);
    Redis::shouldReceive('funnel')->once()->with('moysklad-client.account_concurrency')->andReturn($builder);
    Redis::shouldReceive('funnel')->once()->with("moysklad-client.user_concurrency:{$tokenHash}")->andReturn($builder);

    Http::fake(['*' => Http::response(['id' => 'p-1'], 200)]);

    expect($this->client->get('entity/product'))->toBe(['id' => 'p-1']);
});

it('serializes dto payloads before sending json', function () {
    fakeRedisThrottle();
    Http::fake(['*' => Http::response(['id' => 'p-1'], 200)]);

    $this->client->send(MoySkladRequest::post(
        'entity/product',
        new SimpleMoySkladDto(name: 'Brake pad', article: 'ABC-123'),
    ));

    Http::assertSent(function ($request) {
        return $request->data() === [
            'name' => 'Brake pad',
            'article' => 'ABC-123',
        ];
    });
});

it('serializes dto collections for batch payloads', function () {
    fakeRedisThrottle();
    Http::fake(['*' => Http::response([['id' => 'p-1'], ['id' => 'p-2']], 200)]);

    $this->client->send(MoySkladRequest::post(
        'entity/product/batch',
        new MoySkladDtoCollection([
            new SimpleMoySkladDto(name: 'One'),
            new SimpleMoySkladDto(name: 'Two', article: 'TWO'),
        ]),
    ));

    Http::assertSent(function ($request) {
        return $request->data() === [
            ['name' => 'One'],
            ['name' => 'Two', 'article' => 'TWO'],
        ];
    });
});

it('hydrates dto collections from response rows', function () {
    $collection = MoySkladDtoCollection::fromRows(SimpleMoySkladDto::class, [
        ['name' => 'One'],
        ['name' => 'Two', 'article' => 'TWO'],
    ]);

    expect($collection)->toHaveCount(2);
    expect($collection->toArray())->toBe([
        ['name' => 'One'],
        ['name' => 'Two', 'article' => 'TWO'],
    ]);
});
