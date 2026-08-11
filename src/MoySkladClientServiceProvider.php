<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient;

use Illuminate\Support\ServiceProvider;
use PkmStudio\MoySkladClient\Contracts\MoySkladCacheRepositoryInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladCircuitBreakerInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladNotifierInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladPayloadSerializerInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladRateLimiterInterface;
use PkmStudio\MoySkladClient\Contracts\MoySkladRouteRegistryInterface;
use PkmStudio\MoySkladClient\Http\AutoMoySkladRateLimiter;
use PkmStudio\MoySkladClient\Http\MoySkladCacheRepository;
use PkmStudio\MoySkladClient\Http\MoySkladCircuitBreaker;
use PkmStudio\MoySkladClient\Http\MoySkladHttpClient;
use PkmStudio\MoySkladClient\Http\MoySkladPayloadGuard;
use PkmStudio\MoySkladClient\Http\MoySkladPayloadSerializer;
use PkmStudio\MoySkladClient\Http\NullMoySkladRateLimiter;
use PkmStudio\MoySkladClient\Http\RedisMoySkladRateLimiter;
use PkmStudio\MoySkladClient\Http\NullMoySkladClient;
use PkmStudio\MoySkladClient\Notifications\NullMoySkladNotifier;
use PkmStudio\MoySkladClient\OpenApi\MoySkladRouteRegistry;
use InvalidArgumentException;

/**
 * Service Provider пакета `pkmstudio/moysklad-client`.
 *
 * Регистрирует конфигурацию и DI-биндинги транспортного слоя. Пакет не зависит от классов
 * приложения — потребитель переопределяет `MoySkladNotifierInterface` своей реализацией
 * (Telegram/Slack/...) в собственном service provider, если нужны реальные уведомления.
 */
class MoySkladClientServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/moysklad-client.php',
            'moysklad-client',
        );

        $this->app->bind(MoySkladNotifierInterface::class, NullMoySkladNotifier::class);
        $this->app->bind(MoySkladRateLimiterInterface::class, static function (): MoySkladRateLimiterInterface {
            return match ((string) config('moysklad-client.rate_limit.driver', 'auto')) {
                'auto' => new AutoMoySkladRateLimiter,
                'none' => new NullMoySkladRateLimiter,
                'redis' => new RedisMoySkladRateLimiter,
                default => throw new InvalidArgumentException(
                    'Некорректный moysklad-client.rate_limit.driver. Допустимые значения: auto, redis, none.'
                ),
            };
        });
        $this->app->bind(MoySkladCacheRepositoryInterface::class, MoySkladCacheRepository::class);
        $this->app->bind(MoySkladPayloadSerializerInterface::class, MoySkladPayloadSerializer::class);
        $this->app->singleton(MoySkladRouteRegistryInterface::class, MoySkladRouteRegistry::class);

        $this->app->singleton(MoySkladCircuitBreaker::class, static function ($app): MoySkladCircuitBreaker {
            return new MoySkladCircuitBreaker(
                notifier: $app->make(MoySkladNotifierInterface::class),
            );
        });
        $this->app->alias(MoySkladCircuitBreaker::class, MoySkladCircuitBreakerInterface::class);

        $this->app->singleton(MoySkladHttpClient::class, static function ($app): MoySkladHttpClient {
            return new MoySkladHttpClient(
                circuit: $app->make(MoySkladCircuitBreakerInterface::class),
                rateLimiter: $app->make(MoySkladRateLimiterInterface::class),
                payloadGuard: $app->make(MoySkladPayloadGuard::class),
                cache: $app->make(MoySkladCacheRepositoryInterface::class),
                payloadSerializer: $app->make(MoySkladPayloadSerializerInterface::class),
            );
        });

        if (config('moysklad-client.enabled', true)) {
            $this->app->alias(MoySkladHttpClient::class, MoySkladClientInterface::class);
        } else {
            $this->app->singleton(MoySkladClientInterface::class, NullMoySkladClient::class);
        }

        $this->app->singleton(MoySkladClientSdk::class, static function ($app): MoySkladClientSdk {
            return new MoySkladClientSdk(
                client: $app->make(MoySkladClientInterface::class),
            );
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/moysklad-client.php' => $this->app->configPath('moysklad-client.php'),
        ], 'moysklad-client-config');
    }
}
