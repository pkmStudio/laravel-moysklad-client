<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Legacy\Endpoints;

use Illuminate\Support\Facades\Cache;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Traits\BuildsMeta;

/**
 * Endpoint работы с товарами (`product`) в МойСклад.
 *
 * @deprecated Используйте PkmStudio\MoySkladClient\Api\Dictionaries\Products\ProductsApi и DTO.
 */
class ProductEndpoint
{
    use BuildsMeta;

    private const CACHE_TTL = 3600; // 1 час

    private const CACHE_PREFIX = 'moysklad-client:product:article:';

    private const CACHE_PREFIX_EXTERNAL_CODE = 'moysklad-client:product:external_code:';

    public function __construct(
        private readonly MoySkladClientInterface $client,
    ) {}

    /**
     * Находит товар по артикулу.
     *
     * Шаги:
     * 1. Проверяет cache по article.
     * 2. При cache miss запрашивает `entity/product` с filter по article.
     * 3. Возвращает первую строку из `rows`.
     *
     * @return array<string, mixed>|null
     */
    public function findByArticle(string $article): ?array
    {
        $cacheKey = self::CACHE_PREFIX.$article;

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($article) {
            $response = $this->client->get(EntityType::Product->endpoint(), [
                'filter' => "article={$article}",
            ]);

            return $response['rows'][0] ?? null;
        });
    }

    /**
     * Находит товар по `externalCode`.
     *
     * Шаги:
     * 1. Проверяет cache по externalCode.
     * 2. При cache miss запрашивает `entity/product` с filter по externalCode.
     * 3. Возвращает первую строку из `rows`.
     *
     * @return array<string, mixed>|null
     */
    public function findByExternalCode(string $externalCode): ?array
    {
        $cacheKey = self::CACHE_PREFIX_EXTERNAL_CODE.md5($externalCode);

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($externalCode) {
            $response = $this->client->get(EntityType::Product->endpoint(), [
                'filter' => "externalCode={$externalCode}",
            ]);

            return $response['rows'][0] ?? null;
        });
    }

    /**
     * Создаёт товар в МойСклад.
     *
     * Шаги:
     * 1. Отправляет POST `entity/product`.
     * 2. Очищает cache для известных ключей созданного товара.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function create(array $payload): array
    {
        $created = $this->client->post(EntityType::Product->endpoint(), $payload);
        $this->clearKnownCache($created);

        return $created;
    }

    /**
     * Обновляет товар в МойСклад по UUID.
     *
     * Шаги:
     * 1. Отправляет PUT `entity/product/{id}`.
     * 2. Очищает cache для известных ключей обновлённого товара.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function updateById(string $id, array $payload): array
    {
        $updated = $this->client->put(EntityType::Product->endpoint()."/{$id}", $payload);
        $this->clearKnownCache($updated);

        return $updated;
    }

    /**
     * Архивирует товар в МойСклад через обновление поля `archived`.
     *
     * @return array<string, mixed>
     */
    public function archiveById(string $id): array
    {
        return $this->updateById($id, ['archived' => true]);
    }

    /**
     * Удаляет товар в МойСклад.
     */
    public function deleteById(string $id): void
    {
        $this->client->delete(EntityType::Product->endpoint()."/{$id}");
    }

    /**
     * Формирует meta-блок товара для связанных сущностей МойСклад.
     *
     * @return array<string, mixed>
     */
    public function productMeta(string $productId): array
    {
        return $this->meta(EntityType::Product, $productId);
    }

    /**
     * Сбрасывает cache-поиск по известным ключам товара.
     *
     * Шаги:
     * 1. Извлекает article и externalCode из ответа МойСклад.
     * 2. Очищает cache по каждому найденному ключу.
     *
     * @param  array<string, mixed>  $product
     */
    private function clearKnownCache(array $product): void
    {
        $article = $product['article'] ?? null;
        $externalCode = $product['externalCode'] ?? null;

        if (is_string($article) && $article !== '') {
            Cache::forget(self::CACHE_PREFIX.$article);
        }

        if (is_string($externalCode) && $externalCode !== '') {
            Cache::forget(self::CACHE_PREFIX_EXTERNAL_CODE.md5($externalCode));
        }
    }
}
