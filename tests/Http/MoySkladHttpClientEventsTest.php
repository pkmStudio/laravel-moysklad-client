<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use PkmStudio\MoySkladClient\Contracts\MoySkladNotifierInterface;
use PkmStudio\MoySkladClient\Events\MoySkladRequestFailed;
use PkmStudio\MoySkladClient\Events\MoySkladRequestSucceeded;
use PkmStudio\MoySkladClient\Exceptions\MoySkladApiDisabledException;
use PkmStudio\MoySkladClient\Exceptions\MoySkladException;
use PkmStudio\MoySkladClient\Http\MoySkladCircuitBreaker;
use PkmStudio\MoySkladClient\Http\MoySkladHttpClient;

/**
 * These events are extension points for the consuming app — the package intentionally binds no
 * listeners to them (see plan-moysklad.md). Only the dispatch contract is tested here.
 */
beforeEach(function () {
    Cache::flush();
    fakeRedisThrottle();

    $notifier = Mockery::mock(MoySkladNotifierInterface::class)->shouldIgnoreMissing();
    $this->client = new MoySkladHttpClient(new MoySkladCircuitBreaker($notifier));
});

it('dispatches MoySkladRequestSucceeded after a successful request', function () {
    Event::fake();
    Http::fake(['*' => Http::response(['id' => 'p-1'], 200)]);

    $this->client->get('entity/product');

    Event::assertDispatched(MoySkladRequestSucceeded::class, function (MoySkladRequestSucceeded $event) {
        return $event->method === 'GET'
            && $event->uri === 'entity/product'
            && $event->response === ['id' => 'p-1'];
    });
    Event::assertNotDispatched(MoySkladRequestFailed::class);
});

it('dispatches MoySkladRequestFailed with the underlying exception on a non-retryable error', function () {
    Event::fake();
    Http::fake(['*' => Http::response(['errors' => [['error' => 'Bad request', 'code' => 42]]], 400)]);

    expect(fn () => $this->client->get('entity/product'))->toThrow(MoySkladException::class);

    Event::assertDispatched(MoySkladRequestFailed::class, function (MoySkladRequestFailed $event) {
        return $event->method === 'GET'
            && $event->uri === 'entity/product'
            && $event->exception instanceof MoySkladException;
    });
    Event::assertNotDispatched(MoySkladRequestSucceeded::class);
});

it('dispatches MoySkladRequestFailed exactly once when the circuit breaker trips', function () {
    Event::fake();
    Http::fake(['*' => Http::response(['errors' => [['error' => 'Unauthorized']]], 401)]);

    expect(fn () => $this->client->get('entity/product'))->toThrow(MoySkladApiDisabledException::class);

    Event::assertDispatchedTimes(MoySkladRequestFailed::class, 1);
});
