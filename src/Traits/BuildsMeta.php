<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Traits;

use PkmStudio\MoySkladClient\Enums\EntityType;

/**
 * Сборка meta-объектов для МойСклад JSON API.
 *
 * МойСклад требует передавать связанные объекты через поле meta.href, а не просто ID.
 * Этот трейт инкапсулирует сборку ссылок, чтобы не дублировать строки по endpoint-классам.
 */
trait BuildsMeta
{
    /**
     * Возвращает базовый URL API МойСклад без завершающего `/`.
     */
    private function baseUrl(): string
    {
        return rtrim((string) config('moysklad-client.base_url'), '/');
    }

    /**
     * Формирует стандартный meta-блок для ссылочной сущности.
     *
     * @return array<string, mixed>
     */
    protected function meta(EntityType $type, string $id): array
    {
        return [
            'meta' => [
                'href' => $this->href($type, $id),
                'type' => $type->value,
                'mediaType' => 'application/json',
            ],
        ];
    }

    /**
     * Формирует абсолютный href на сущность API.
     */
    protected function href(EntityType $type, string $id): string
    {
        return $this->baseUrl()."/{$type->endpoint()}/{$id}";
    }

    /**
     * Формирует meta-блок для статуса заказа через `metadata/states/{id}`.
     *
     * @return array<string, mixed>
     */
    protected function stateMeta(EntityType $type, string $stateId): array
    {
        return [
            'meta' => [
                'href' => $this->baseUrl()."/{$type->endpoint()}/metadata/states/{$stateId}",
                'type' => 'state',
                'mediaType' => 'application/json',
            ],
        ];
    }
}
