<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Legacy\Endpoints;

use Illuminate\Support\Facades\Cache;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Traits\BuildsMeta;

/**
 * Endpoint работы с контрагентами МойСклад.
 *
 * Полезен там, где нужно связать заказ/документ с контрагентом по его имени в МойСклад.
 *
 * @deprecated Используйте DTO-first group API-классы и DTO.
 */
class CounterpartyEndpoint
{
    use BuildsMeta;

    private const CACHE_TTL = 86400; // 24 часа, контрагенты практически не меняются

    private const CACHE_PREFIX = 'moysklad-client:counterparty:name:';

    public function __construct(
        private readonly MoySkladClientInterface $client,
    ) {}

    /**
     * Находит контрагента по имени.
     *
     * Шаги:
     * - Ищет в кеше по имени.
     * - При cache-miss запрашивает API `entity/counterparty`.
     * - Возвращает первую найденную строку.
     *
     * @return array<string, mixed>|null
     */
    public function findByName(string $name): ?array
    {
        $cacheKey = self::CACHE_PREFIX.$name;

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($name) {
            $response = $this->client->get(EntityType::Counterparty->endpoint(), [
                'filter' => "name={$name}",
            ]);

            return $response['rows'][0] ?? null;
        });
    }
}
