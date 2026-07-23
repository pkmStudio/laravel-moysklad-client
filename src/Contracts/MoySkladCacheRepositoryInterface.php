<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Contracts;

use PkmStudio\MoySkladClient\Http\MoySkladRequest;
use PkmStudio\MoySkladClient\Http\MoySkladResponse;

/**
 * Контракт cache-слоя транспортных ответов МойСклад.
 */
interface MoySkladCacheRepositoryInterface
{
    /**
     * Возвращает, включен ли cache в конфигурации.
     */
    public function enabled(): bool;

    /**
     * Проверяет, можно ли кешировать конкретный запрос.
     */
    public function shouldCache(MoySkladRequest $request): bool;

    /**
     * Возвращает кешированный ответ или null при cache miss.
     */
    public function get(MoySkladRequest $request): ?MoySkladResponse;

    /**
     * Сохраняет успешный ответ в cache.
     */
    public function put(MoySkladRequest $request, MoySkladResponse $response): void;

    /**
     * Инвалидирует cache для write-запроса.
     */
    public function invalidateFor(MoySkladRequest $request): void;
}
