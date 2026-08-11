<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Contracts\MoySkladCacheRepositoryInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladCircuitBreakerInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladPayloadSerializerInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladRateLimiterInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladRouteRegistryInterface;
use PkmStudio\MoySkladClient\Http\AutoMoySkladRateLimiter;
use PkmStudio\MoySkladClient\Http\MoySkladCacheRepository;
use PkmStudio\MoySkladClient\Http\MoySkladCircuitBreaker;
use PkmStudio\MoySkladClient\Http\MoySkladHttpClient;
use PkmStudio\MoySkladClient\Http\MoySkladPayloadSerializer;
use PkmStudio\MoySkladClient\Http\NullMoySkladRateLimiter;
use PkmStudio\MoySkladClient\Http\RedisMoySkladRateLimiter;
use PkmStudio\MoySkladClient\OpenApi\MoySkladRouteRegistry;

it('binds transport extension interfaces to default implementations', function () {
    expect($this->app->make(MoySkladRateLimiterInterface::class))->toBeInstanceOf(AutoMoySkladRateLimiter::class)
        ->and($this->app->make(MoySkladCircuitBreakerInterface::class))->toBeInstanceOf(MoySkladCircuitBreaker::class)
        ->and($this->app->make(MoySkladCacheRepositoryInterface::class))->toBeInstanceOf(MoySkladCacheRepository::class)
        ->and($this->app->make(MoySkladPayloadSerializerInterface::class))->toBeInstanceOf(MoySkladPayloadSerializer::class)
        ->and($this->app->make(MoySkladRouteRegistryInterface::class))->toBeInstanceOf(MoySkladRouteRegistry::class);
});

it('allows disabling Redis guards through config', function () {
    config(['moysklad-client.rate_limit.driver' => 'none']);

    expect($this->app->make(MoySkladRateLimiterInterface::class))->toBeInstanceOf(NullMoySkladRateLimiter::class);
});

it('allows forcing Redis guards through config', function () {
    config(['moysklad-client.rate_limit.driver' => 'redis']);

    expect($this->app->make(MoySkladRateLimiterInterface::class))->toBeInstanceOf(RedisMoySkladRateLimiter::class);
});

it('resolves the enabled client through the public client interface', function () {
    expect($this->app->make(MoySkladClientInterface::class))->toBeInstanceOf(MoySkladHttpClient::class);
});
