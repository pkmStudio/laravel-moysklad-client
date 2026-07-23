<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Contracts;

use PkmStudio\MoySkladClient\Exceptions\MoySkladApiDisabledException;

/**
 * Контракт circuit breaker'а для временной блокировки запросов к МойСклад.
 */
interface MoySkladCircuitBreakerInterface
{
    /**
     * Проверяет, можно ли выполнять запрос.
     *
     * @throws MoySkladApiDisabledException
     */
    public function guard(): void;

    /**
     * Открывает auth circuit после ошибки авторизации.
     */
    public function openAuth(): void;

    /**
     * Открывает server circuit после серии серверных ошибок.
     */
    public function openServer(): void;

    /**
     * Фиксирует серверную ошибку и возвращает текущий счетчик.
     */
    public function recordServerFailure(): int;

    /**
     * Фиксирует успешный запрос и сбрасывает счетчики ошибок.
     */
    public function recordSuccess(): void;
}
