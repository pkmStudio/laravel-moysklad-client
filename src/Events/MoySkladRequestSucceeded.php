<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Events;

/**
 * Диспатчится клиентом после каждого успешного (2xx) запроса к МойСклад.
 *
 * Пакет не регистрирует ни одного слушателя на это событие — оно существует как точка расширения
 * для потребителя (метрики, аудит, инвалидация кеша и т.п.), подписывайтесь в своём приложении.
 */
final readonly class MoySkladRequestSucceeded
{
    /**
     * @param  array<string, mixed>  $response  Декодированное тело ответа МойСклад.
     */
    public function __construct(
        public string $method,
        public string $uri,
        public array $response,
    ) {}
}
