<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Legacy\Endpoints;

use Carbon\Carbon;
use Generator;
use Illuminate\Support\Facades\Cache;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Traits\BuildsMeta;

/**
 * Endpoint работы с заказами покупателя (`customerorder`) в МойСклад.
 *
 * Статусы заказа (`state`) в МойСклад настраиваются на уровне аккаунта и у каждого бизнеса свои —
 * поэтому в отличие от dan-center здесь нет отдельного enum статусов: имя статуса передаётся
 * простой строкой, а какие строки допустимы — решает потребитель пакета.
 *
 * @deprecated Используйте DTO-first group API-классы и DTO.
 */
class CustomerOrderEndpoint
{
    use BuildsMeta;

    public function __construct(
        private readonly MoySkladClientInterface $client,
    ) {}

    /**
     * Возвращает заказы покупателя за период постранично через генератор.
     *
     * Шаги:
     * - Формировать строки дат из Carbon-объектов.
     * - В цикле запрашивать страницы по limit=100 с полным expand позиций.
     * - Yield каждый заказ сразу при получении страницы (без аккумуляции в памяти).
     * - Продолжать до исчерпания страниц (offset >= total или пустой ответ).
     *
     * @return Generator<int, array<string, mixed>>
     */
    public function iterateByPeriod(Carbon $from, Carbon $to): Generator
    {
        $fromStr = $from->format('Y-m-d H:i:s');
        $toStr = $to->format('Y-m-d H:i:s');

        $limit = 100; // максимум 1000 по документации МойСклад, но дольше работает
        $offset = 0;

        do {
            $response = $this->client->get(EntityType::CustomerOrder->endpoint(), [
                'filter' => "moment>={$fromStr};moment<={$toStr}",
                'expand' => 'agent,state,positions.assortment,positions.assortment.productFolder',
                'limit' => $limit,
                'offset' => $offset,
            ]);

            $rows = $response['rows'] ?? [];
            $total = $response['meta']['size'] ?? 0;

            foreach ($rows as $row) {
                yield $row;
            }

            $offset += $limit;
        } while ($offset < $total && count($rows) > 0);
    }

    /**
     * Загружает все заказы покупателя за период в один массив.
     *
     * @return array<int, array<string, mixed>>
     *
     * @deprecated Используйте iterateByPeriod() для экономии памяти при больших диапазонах.
     */
    public function listByPeriod(Carbon $from, Carbon $to): array
    {
        return iterator_to_array($this->iterateByPeriod($from, $to), false);
    }

    /**
     * Загружает все позиции заказа с раскрытием assortment (fallback).
     *
     * Шаги:
     * - В цикле запрашивать страницы позиций через `{orderId}/positions` с expand.
     * - Объединять строки позиций до исчерпания страниц.
     * - Вернуть плоский массив всех позиций с раскрытым assortment.
     *
     * Используется, когда МойСклад не раскрывает `positions.rows` inline даже при limit=100.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPositions(string $orderId): array
    {
        $limit = 100;
        $offset = 0;
        $result = [];

        do {
            $response = $this->client->get(
                EntityType::CustomerOrder->endpoint().'/'.$orderId.'/positions',
                [
                    'expand' => 'assortment,assortment.productFolder',
                    'limit' => $limit,
                    'offset' => $offset,
                ],
            );

            $rows = $response['rows'] ?? [];
            $total = $response['meta']['size'] ?? 0;

            $result = array_merge($result, $rows);
            $offset += $limit;
        } while ($offset < $total && count($rows) > 0);

        return $result;
    }

    /**
     * Находит заказ по внешнему коду маркетплейса/внешней системы.
     *
     * @return array<string, mixed>|null
     */
    public function findByExternalCode(string $code): ?array
    {
        $response = $this->client->get(EntityType::CustomerOrder->endpoint(), [
            'filter' => "externalCode={$code}",
        ]);

        return $response['rows'][0] ?? null;
    }

    /**
     * Создаёт заказ покупателя в МойСклад.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function create(array $payload): array
    {
        return $this->client->post(EntityType::CustomerOrder->endpoint(), $payload);
    }

    /**
     * Находит статус заказа по имени и кеширует его UUID.
     *
     * Шаги:
     * - Проверить cache по имени статуса.
     * - При cache miss запросить метаданные customerorder и найти статус по имени.
     * - Кешировать результат на 24 часа.
     *
     * @param  string  $stateName  Точное имя статуса, как оно настроено в аккаунте МойСклад.
     * @return array<string, mixed>|null
     */
    public function findStateByName(string $stateName): ?array
    {
        $cacheKey = 'moysklad-client:customerorder:state:'.md5($stateName);

        return Cache::remember($cacheKey, 86400, function () use ($stateName) {
            $states = $this->client->get(EntityType::CustomerOrder->endpoint().'/metadata')['states'] ?? [];

            foreach ($states as $s) {
                if ($s['name'] === $stateName) {
                    return $s;
                }
            }

            return null;
        });
    }

    /**
     * Обновляет статус заказа покупателя в МойСклад.
     *
     * @param  string  $msId  UUID заказа в МойСклад.
     * @param  string  $stateId  UUID статуса в МойСклад.
     * @return array<string, mixed>
     */
    public function updateState(string $msId, string $stateId): array
    {
        return $this->client->put(
            EntityType::CustomerOrder->endpoint().'/'.$msId.'?expand=state',
            ['state' => $this->stateMeta(EntityType::CustomerOrder, $stateId)],
        );
    }
}
