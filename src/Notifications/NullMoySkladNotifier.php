<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Notifications;

use PkmStudio\MoySkladClient\Contracts\MoySkladNotifierInterface;

/**
 * Реализация {@see MoySkladNotifierInterface} по умолчанию — ничего не отправляет.
 *
 * Пакет не должен решать за потребителя, куда слать критические уведомления (Telegram/Slack/
 * email/...). Приложение переопределяет биндинг `MoySkladNotifierInterface` в своём service
 * provider, если уведомления реально нужны.
 */
final class NullMoySkladNotifier implements MoySkladNotifierInterface
{
    public function notify(string $message): void {}
}
