<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Contracts;

/**
 * Контракт отправки уведомлений о критических событиях клиента МойСклад (например, срабатывание
 * circuit breaker). Пакет не решает, куда именно слать уведомление — это делает потребитель,
 * связывая интерфейс со своей реализацией (Telegram, Slack, email, ...) в своём service provider.
 */
interface MoySkladNotifierInterface
{
    /**
     * Отправляет уведомление в подключённый канал.
     */
    public function notify(string $message): void;
}
