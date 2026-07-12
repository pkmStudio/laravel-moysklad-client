<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Exceptions;

/**
 * Выбрасывается, когда circuit breaker открыт:
 *  - 401: токен невалиден, клиент отключён на `circuit.auth_ttl` секунд;
 *  - 5xx × N: сервер МойСклад недоступен, клиент отключён на `circuit.server_ttl` секунд.
 *
 * Обрабатывается автоматически через {@see \PkmStudio\MoySkladClient\Jobs\Middleware\
 * MoySkladJobMiddleware}: job освобождается с задержкой retryAfter() секунд.
 */
class MoySkladApiDisabledException extends MoySkladException
{
    /**
     * @param  int  $retryAfter  Рекомендуемая задержка перед повтором, в секундах.
     */
    public function __construct(string $message, private readonly int $retryAfter = 60)
    {
        parent::__construct($message);
    }

    /**
     * Возвращает рекомендуемую задержку перед следующей попыткой, в секундах.
     */
    public function retryAfter(): int
    {
        return $this->retryAfter;
    }
}
