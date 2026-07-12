<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Events;

use Throwable;

/**
 * Диспатчится клиентом, когда запрос к МойСклад в итоге завершается неудачей — исчерпаны попытки
 * retry, сработал circuit breaker (auth/server) или пришла невосстанавливаемая ошибка 4xx.
 *
 * Пакет не регистрирует ни одного слушателя на это событие — оно существует как точка расширения
 * для потребителя (алерты, метрики, ручной fallback и т.п.), подписывайтесь в своём приложении.
 */
final readonly class MoySkladRequestFailed
{
    public function __construct(
        public string $method,
        public string $uri,
        public Throwable $exception,
    ) {}
}
