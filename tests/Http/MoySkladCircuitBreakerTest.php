<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use PkmStudio\MoySkladClient\Contracts\MoySkladNotifierInterface;
use PkmStudio\MoySkladClient\Exceptions\MoySkladApiDisabledException;
use PkmStudio\MoySkladClient\Http\MoySkladCircuitBreaker;

beforeEach(function () {
    Cache::flush();
    $this->notifier = Mockery::mock(MoySkladNotifierInterface::class);
    $this->breaker = new MoySkladCircuitBreaker($this->notifier);
});

it('lets requests through when both circuits are closed', function () {
    $this->breaker->guard();
})->throwsNoExceptions();

it('opens the auth circuit and blocks guard() until it expires', function () {
    $this->notifier->shouldReceive('notify')->once();

    $this->breaker->openAuth();

    expect(fn () => $this->breaker->guard())->toThrow(MoySkladApiDisabledException::class);
});

it('opens the server circuit and blocks guard() until it expires', function () {
    $this->notifier->shouldReceive('notify')->once();

    $this->breaker->openServer();

    expect(fn () => $this->breaker->guard())->toThrow(MoySkladApiDisabledException::class);
});

it('increments the server failure counter atomically across calls', function () {
    expect($this->breaker->recordServerFailure())->toBe(1);
    expect($this->breaker->recordServerFailure())->toBe(2);
    expect($this->breaker->recordServerFailure())->toBe(3);
});

it('resets the server failure counter on success', function () {
    $this->breaker->recordServerFailure();
    $this->breaker->recordServerFailure();

    $this->breaker->recordSuccess();

    expect($this->breaker->recordServerFailure())->toBe(1);
});

it('clears the failure counter once the server circuit opens', function () {
    $this->notifier->shouldReceive('notify')->once();

    $this->breaker->recordServerFailure();
    $this->breaker->recordServerFailure();
    $this->breaker->openServer();

    // The counter itself is forgotten on open (guard() blocks further attempts anyway).
    expect(Cache::has('moysklad-client.circuit.server_failures'))->toBeFalse();
});
