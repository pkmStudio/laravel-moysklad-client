<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Legacy\Endpoints;

use Illuminate\Support\Facades\Cache;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Exceptions\MoySkladException;
use PkmStudio\MoySkladClient\Traits\BuildsMeta;

/**
 * Endpoint для работы с группами товаров (`productFolder`) в МойСклад.
 *
 * Используется для привязки товара к группе, например, по имени категории/типа.
 *
 * @deprecated Используйте DTO-first group API-классы и DTO.
 */
class ProductFolderEndpoint
{
    use BuildsMeta;

    private const CACHE_TTL = 3600; // 1 час

    private const CACHE_PREFIX_FOLDER_NAME = 'moysklad-client:product_folder:name:';

    private const CACHE_PREFIX_FOLDER_PARENT = 'moysklad-client:product_folder:parent:';

    public function __construct(
        private readonly MoySkladClientInterface $client,
    ) {}

    /**
     * Находит группу товаров по имени.
     *
     * Шаги:
     * 1. Строит legacy cache key только по имени.
     * 2. Запрашивает первую группу товаров по filter `name`.
     *
     * @return array<string, mixed>|null
     */
    public function findByName(string $name): ?array
    {
        $cacheKey = self::CACHE_PREFIX_FOLDER_NAME.md5($name);

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($name) {
            $response = $this->client->get(EntityType::ProductFolder->endpoint(), [
                'filter' => "name={$name}",
            ]);

            return $response['rows'][0] ?? null;
        });
    }

    /**
     * Находит группу товаров по имени и parent productFolder.
     *
     * Шаги:
     * 1. Нормализует имя папки.
     * 2. Для корневой папки использует legacy-поиск по имени.
     * 3. Для дочерней папки строит cache key с parent id.
     * 4. Запрашивает первую папку с filter по name и productFolder.
     *
     * @return array<string, mixed>|null
     */
    public function findByNameAndParent(string $name, ?string $parentId = null): ?array
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            return null;
        }

        if ($parentId === null || $parentId === '') {
            return $this->findByName($trimmed);
        }

        $cacheKey = self::CACHE_PREFIX_FOLDER_PARENT.md5($trimmed.'|'.$parentId);

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($trimmed, $parentId): ?array {
            // МойСклад не поддерживает фильтрацию entity/productfolder по полю `productFolder`
            // (ошибка 1034). Получаем все папки по имени и ищем совпадение по parent href в памяти.
            $response = $this->client->get(EntityType::ProductFolder->endpoint(), [
                'filter' => "name={$trimmed}",
            ]);

            foreach ($response['rows'] ?? [] as $row) {
                $rowParentHref = $row['productFolder']['meta']['href'] ?? null;
                if (is_string($rowParentHref) && str_ends_with($rowParentHref, "/{$parentId}")) {
                    return $row;
                }
            }

            return null;
        });
    }

    /**
     * Создаёт группу товаров.
     *
     * Шаги:
     * 1. Формирует payload группы товаров.
     * 2. При наличии parent id добавляет meta родительской productFolder.
     * 3. Очищает cache поиска по имени и parent.
     *
     * @return array<string, mixed>
     */
    public function create(string $name, ?string $parentId = null): array
    {
        $payload = [
            'name' => $name,
        ];

        if ($parentId !== null && $parentId !== '') {
            $payload['productFolder'] = $this->productFolderMeta($parentId);
        }

        $folder = $this->client->post(EntityType::ProductFolder->endpoint(), $payload);

        $this->clearCacheByName($name);
        $this->clearCacheByNameAndParent($name, $parentId);

        return $folder;
    }

    /**
     * Возвращает существующую группу товаров по имени или создаёт новую.
     *
     * Шаги:
     * 1. Нормализует имя папки.
     * 2. Проверяет существование найденной папки в МойСклад.
     * 3. При stale cache повторяет поиск после очистки.
     * 4. Создаёт папку, если существующая не найдена.
     *
     * @return array<string, mixed>|null
     */
    public function ensureByName(string $name): ?array
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            return null;
        }

        $folder = $this->findByName($trimmed);
        if ($folder && $this->isExistingFolder($folder)) {
            return $folder;
        }

        $this->clearCacheByName($trimmed);
        $folder = $this->findByName($trimmed);
        if ($folder && $this->isExistingFolder($folder)) {
            return $folder;
        }

        return $this->create($trimmed);
    }

    /**
     * Возвращает существующую иерархию папок или создаёт недостающие уровни.
     *
     * Шаги:
     * 1. Последовательно проходит по именам папок.
     * 2. Для каждого уровня ищет папку с учётом parent id.
     * 3. При stale cache очищает parent-aware ключ и повторяет поиск.
     * 4. Создаёт недостающий уровень и возвращает последнюю папку пути.
     *
     * @param  array<int, string>  $names
     * @return array<string, mixed>|null
     */
    public function ensurePath(array $names): ?array
    {
        $parentId = null;
        $current = null;

        foreach ($names as $name) {
            $trimmed = trim($name);
            if ($trimmed === '') {
                return null;
            }

            $folder = $this->findByNameAndParent($trimmed, $parentId);
            if ($folder && $this->isExistingFolder($folder)) {
                $current = $folder;
                $parentId = (string) $folder['id'];

                continue;
            }

            $this->clearCacheByNameAndParent($trimmed, $parentId);
            $folder = $this->findByNameAndParent($trimmed, $parentId);
            if ($folder && $this->isExistingFolder($folder)) {
                $current = $folder;
                $parentId = (string) $folder['id'];

                continue;
            }

            $current = $this->create($trimmed, $parentId);
            $parentId = (string) $current['id'];
        }

        return $current;
    }

    /**
     * Находит группу товаров по UUID с кешем на 1 час.
     *
     * Шаги:
     * 1. Строит cache key по id папки.
     * 2. Запрашивает GET entity/productfolder/{id}.
     *
     * @return array<string, mixed>|null
     */
    public function findById(string $id): ?array
    {
        $cacheKey = 'moysklad-client:product_folder:id:'.md5($id);

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($id): ?array {
            try {
                return $this->client->get(EntityType::ProductFolder->endpoint()."/{$id}");
            } catch (MoySkladException $e) {
                if ($e->getCode() === 404) {
                    return null;
                }

                throw $e;
            }
        });
    }

    /**
     * Формирует meta-блок productFolder для payload товара.
     *
     * @return array<string, mixed>
     */
    public function productFolderMeta(string $folderId): array
    {
        return $this->meta(EntityType::ProductFolder, $folderId);
    }

    /**
     * Проверяет, что товар принадлежит указанной группе товаров.
     *
     * @param  array<string, mixed>  $product
     */
    public function containsProduct(array $product, string $folderId): bool
    {
        $resolvedFolderId = $this->resolveFolderIdFromProduct($product);

        return $resolvedFolderId !== null && $resolvedFolderId === $folderId;
    }

    /**
     * Сбрасывает кеш поиска группы по имени.
     */
    private function clearCacheByName(string $name): void
    {
        Cache::forget(self::CACHE_PREFIX_FOLDER_NAME.md5($name));
    }

    /**
     * Сбрасывает cache поиска группы по имени и parent id.
     */
    private function clearCacheByNameAndParent(string $name, ?string $parentId): void
    {
        if ($parentId === null || $parentId === '') {
            return;
        }

        Cache::forget(self::CACHE_PREFIX_FOLDER_PARENT.md5($name.'|'.$parentId));
    }

    /**
     * Проверяет, что productFolder существует в МойСклад.
     *
     * Шаги:
     * 1. Проверяет наличие id в найденной папке.
     * 2. Выполняет контрольный GET по id.
     * 3. Возвращает false для 404 и пробрасывает остальные ошибки.
     *
     * @param  array<string, mixed>  $folder
     */
    private function isExistingFolder(array $folder): bool
    {
        $folderId = $folder['id'] ?? null;
        if (! is_string($folderId) || $folderId === '') {
            return false;
        }

        try {
            $this->client->get(EntityType::ProductFolder->endpoint()."/{$folderId}");

            return true;
        } catch (MoySkladException $e) {
            if ($e->getCode() === 404) {
                return false;
            }

            throw $e;
        }
    }

    /**
     * Извлекает UUID productFolder из товара МойСклад.
     *
     * Шаги:
     * 1. Читает href productFolder из meta товара.
     * 2. Разбирает path URL и возвращает последний сегмент.
     *
     * @param  array<string, mixed>  $product
     */
    private function resolveFolderIdFromProduct(array $product): ?string
    {
        $href = $product['productFolder']['meta']['href'] ?? null;
        if (! is_string($href) || $href === '') {
            return null;
        }

        $parts = parse_url($href);
        $path = $parts['path'] ?? null;
        if (! is_string($path) || $path === '') {
            return null;
        }

        $segments = explode('/', trim($path, '/'));
        $id = end($segments);

        return is_string($id) && $id !== '' ? $id : null;
    }
}
