<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Assortment` из Remap 1.2.
 */
final readonly class AssortmentEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Удалить позиции ассортимента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/assortment/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/assortment/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Assortment`.
     * @return DeleteRowResultDto
     */
    public function deleteAssortmentPositionsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteAssortmentPositionsBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить список ассортимента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/assortment`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/assortment` через Laravel transport.
     * 4. Возвращает ответ как `AssortmentListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return AssortmentListDto
     */
    public function getAssortment(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\AssortmentListDto
    {
        $response = $this->operation(
            'getAssortment',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AssortmentListDto::class, $response);
    }

    /**
     * Получить настройки ассортимента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/assortment/settings`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/assortment/settings` через Laravel transport.
     * 4. Возвращает ответ как `AssortmentSettingsDto`.
     *
     * @return AssortmentSettingsDto
     */
    public function getAssortmentSettings(): \PkmStudio\MoySkladClient\DTOs\Generated\AssortmentSettingsDto
    {
        $response = $this->operation(
            'getAssortmentSettings',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AssortmentSettingsDto::class, $response);
    }

    /**
     * Изменить настройки ассортимента.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/assortment/settings`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/assortment/settings` через Laravel transport.
     * 5. Возвращает ответ как `AssortmentSettingsDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AssortmentSettings`.
     * @return AssortmentSettingsDto
     */
    public function updateAssortmentSettings(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AssortmentSettingsDto
    {
        $response = $this->operation(
            'updateAssortmentSettings',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AssortmentSettingsDto::class, $response);
    }

}
