<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redis;
use PkmStudio\MoySkladClient\Contracts\MoySkladNotifierInterface;
use PkmStudio\MoySkladClient\Exceptions\MoySkladApiDisabledException;
use PkmStudio\MoySkladClient\Exceptions\MoySkladException;
use PkmStudio\MoySkladClient\Http\MoySkladCircuitBreaker;
use PkmStudio\MoySkladClient\Http\MoySkladHttpClient;

/**
 * Заменяет Redis::throttle() на фейковый builder, который всегда сразу отдаёт слот (или всегда
 * "отказывает", если $granted=false) — реальный Redis для этих тестов не нужен, интересует только
 * логика retry/circuit-breaker самого MoySkladHttpClient.
 */
function fakeRedisThrottle(bool $granted = true): void
{
    $builder = new class($granted)
    {
        public function __construct(private readonly bool $granted) {}

        public function allow($n)
        {
            return $this;
        }

        public function every($n)
        {
            return $this;
        }

        public function block($n)
        {
            return $this;
        }

        public function then(callable $success, callable $failure)
        {
            return $this->granted ? $success() : $failure();
        }
    };

    Redis::shouldReceive('throttle')->andReturn($builder);
}

beforeEach(function () {
    Cache::flush();

    $this->notifier = Mockery::mock(MoySkladNotifierInterface::class)->shouldIgnoreMissing();
    $this->client = new MoySkladHttpClient(new MoySkladCircuitBreaker($this->notifier));
});

it('returns the decoded JSON body on a successful response', function () {
    fakeRedisThrottle();
    Http::fake(['*' => Http::response(['id' => 'p-1'], 200)]);

    expect($this->client->get('entity/product'))->toBe(['id' => 'p-1']);
});

it('sends a bearer token and gzip headers', function () {
    fakeRedisThrottle();
    config(['moysklad-client.token' => 'secret-token']);
    Http::fake(['*' => Http::response([], 200)]);

    $this->client->get('entity/product');

    Http::assertSent(function ($request) {
        return $request->hasHeader('Authorization', 'Bearer secret-token')
            && $request->hasHeader('Accept-Encoding', 'gzip');
    });
});

it('opens the auth circuit and throws on a 401 without retrying', function () {
    fakeRedisThrottle();
    Http::fake(['*' => Http::response(['errors' => [['error' => 'Unauthorized']]], 401)]);

    expect(fn () => $this->client->get('entity/product'))
        ->toThrow(MoySkladApiDisabledException::class);

    Http::assertSentCount(1);

    // Circuit is now open: a second call must fail fast via guard(), without any HTTP call.
    Http::fake(['*' => Http::response(['id' => 'should-not-be-reached'], 200)]);
    expect(fn () => $this->client->get('entity/product'))
        ->toThrow(MoySkladApiDisabledException::class);
    Http::assertSentCount(0);
});

it('retries on 429 and succeeds on the next attempt', function () {
    fakeRedisThrottle();
    Http::fakeSequence()
        ->push(['errors' => [['error' => 'Too many requests']]], 429)
        ->push(['id' => 'p-1'], 200);

    expect($this->client->get('entity/product'))->toBe(['id' => 'p-1']);
    Http::assertSentCount(2);
});

it('opens the server circuit after reaching the 5xx threshold', function () {
    fakeRedisThrottle();
    // Test config sets retry.max_attempts=2 and circuit.server_threshold=2, so two consecutive
    // 5xx responses within a single request() call trip the breaker.
    Http::fake(['*' => Http::response(['errors' => [['error' => 'Server error']]], 500)]);

    expect(fn () => $this->client->get('entity/product'))
        ->toThrow(MoySkladApiDisabledException::class);

    Http::assertSentCount(2);
});

it('throws immediately on a non-retryable 4xx without retrying', function () {
    fakeRedisThrottle();
    Http::fake(['*' => Http::response(['errors' => [['error' => 'Bad request', 'code' => 42]]], 400)]);

    expect(fn () => $this->client->get('entity/product'))
        ->toThrow(MoySkladException::class, 'МойСклад [400] Bad request (code: 42)');

    Http::assertSentCount(1);
});

it('throws when the local Redis throttle denies a slot on every attempt', function () {
    fakeRedisThrottle(granted: false);

    expect(fn () => $this->client->get('entity/product'))
        ->toThrow(MoySkladException::class);

    Http::assertNothingSent();
});
