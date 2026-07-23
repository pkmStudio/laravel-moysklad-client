<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Legacy\Endpoints;

use Illuminate\Support\Facades\Cache;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;

/**
 * Endpoint работы с комплектами (`bundle`) в МойСклад.
 *
 * @deprecated Используйте DTO-first group API-классы и DTO.
 */
final readonly class BundleEndpoint
{
    private const int CACHE_TTL = 3600;

    private const string CACHE_PREFIX_ARTICLE = 'moysklad-client:bundle:article:';

    private const string CACHE_PREFIX_ID = 'moysklad-client:bundle:id:';

    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Находит комплект по UUID.
     *
     * Шаги:
     * - Проверить cache по ключу id (+ expand).
     * - При cache miss запросить `entity/bundle/{id}`.
     *
     * @return array<string, mixed>|null
     */
    public function findById(string $id, string $expand = ''): ?array
    {
        if ($id === '') {
            return null;
        }

        $cacheKey = self::CACHE_PREFIX_ID.$id.($expand !== '' ? ':'.md5($expand) : '');

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($id, $expand): array {
            $query = $expand !== '' ? ['expand' => $expand] : [];

            return $this->client->get(EntityType::Bundle->endpoint()."/{$id}", $query);
        });
    }

    /**
     * Находит комплект по артикулу.
     *
     * Шаги:
     * - Проверить cache по ключу article.
     * - При cache miss запросить первую строку `entity/bundle` с filter по article.
     *
     * @return array<string, mixed>|null
     */
    public function findByArticle(string $article): ?array
    {
        $trimmed = trim($article);
        if ($trimmed === '') {
            return null;
        }

        return Cache::remember(self::CACHE_PREFIX_ARTICLE.$trimmed, self::CACHE_TTL, function () use ($trimmed): ?array {
            $response = $this->client->get(EntityType::Bundle->endpoint(), [
                'filter' => "article={$trimmed}",
            ]);

            return $response['rows'][0] ?? null;
        });
    }

    /**
     * Создаёт комплект в МойСклад.
     *
     * Шаги:
     * - Отправить POST `entity/bundle` с payload.
     * - Очистить cache для созданного комплекта.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function create(array $payload): array
    {
        $created = $this->client->post(EntityType::Bundle->endpoint(), $payload);
        $this->clearKnownCache($created);

        return $created;
    }

    /**
     * Обновляет комплект в МойСклад по UUID.
     *
     * Шаги:
     * - Очистить cache по предыдущему article, если он известен.
     * - Отправить PUT `entity/bundle/{id}` с payload.
     * - Очистить cache для обновлённого комплекта.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function updateById(string $id, array $payload, ?string $previousArticle = null): array
    {
        if (is_string($previousArticle) && $previousArticle !== '') {
            Cache::forget(self::CACHE_PREFIX_ARTICLE.$previousArticle);
        }

        $updated = $this->client->put(EntityType::Bundle->endpoint()."/{$id}", $payload);
        $this->clearKnownCache($updated);

        return $updated;
    }

    /**
     * Архивирует комплект в МойСклад.
     *
     * @return array<string, mixed>
     */
    public function archiveById(string $id): array
    {
        return $this->updateById($id, ['archived' => true]);
    }

    /**
     * Удаляет комплект в МойСклад.
     */
    public function deleteById(string $id): void
    {
        $this->client->delete(EntityType::Bundle->endpoint()."/{$id}");
    }

    /**
     * Сбрасывает cache-поиск по известным ключам комплекта.
     *
     * Шаги:
     * - Извлечь id и article из ответа МойСклад.
     * - Удалить cache по id и article, если значения присутствуют.
     *
     * @param  array<string, mixed>  $bundle
     */
    private function clearKnownCache(array $bundle): void
    {
        $id = $bundle['id'] ?? null;
        $article = $bundle['article'] ?? null;

        if (is_string($id) && $id !== '') {
            Cache::forget(self::CACHE_PREFIX_ID.$id);
        }

        if (is_string($article) && $article !== '') {
            Cache::forget(self::CACHE_PREFIX_ARTICLE.$article);
        }
    }
}
