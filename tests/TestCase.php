<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use PkmStudio\MoySkladClient\MoySkladClientServiceProvider;

/**
 * Базовый TestCase пакета на основе Orchestra Testbench.
 *
 * Регистрирует сервис-провайдер пакета в тестовом приложении Laravel и настраивает cache/redis
 * драйверы, нужные circuit breaker'у и rate-limit'у клиента.
 */
abstract class TestCase extends Orchestra
{
    /**
     * Возвращает провайдеры пакета для тестового приложения.
     *
     * @param  \Illuminate\Foundation\Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            MoySkladClientServiceProvider::class,
        ];
    }

    /**
     * Настраивает окружение тестового приложения.
     *
     * Шаги:
     * 1. Переключает cache на array-драйвер — быстрый и не требует внешних сервисов.
     * 2. Задаёт тестовые значения конфигурации клиента МойСклад.
     *
     * @param  \Illuminate\Foundation\Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('cache.default', 'array');

        $app['config']->set('moysklad-client.enabled', true);
        $app['config']->set('moysklad-client.token', 'test-token');
        $app['config']->set('moysklad-client.base_url', 'https://api.moysklad.test/api/remap/1.2');
        $app['config']->set('moysklad-client.retry.max_attempts', 2);
        $app['config']->set('moysklad-client.retry.sleep_ms', 0);
        $app['config']->set('moysklad-client.circuit.server_threshold', 2);
    }
}
