<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `PriceTypes` из Remap 1.2.
 */
final readonly class PriceTypesEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать или изменить типы цен.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `context/companysettings/pricetype`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST context/companysettings/pricetype` через Laravel transport.
     * 5. Возвращает ответ как `BatchResponseEntityDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `PriceType`.
     * @return BatchResponseEntityDto
     */
    public function createPriceTypesBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto
    {
        $response = $this->operation(
            'createPriceTypesBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BatchResponseEntityDto::class, $response);
    }

    /**
     * Получить тип цены по умолчанию.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `context/companysettings/pricetype/default`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET context/companysettings/pricetype/default` через Laravel transport.
     * 4. Возвращает ответ как `PriceTypeDto`.
     *
     * @return PriceTypeDto
     */
    public function getDefaultPriceType(): \PkmStudio\MoySkladClient\DTOs\Generated\PriceTypeDto
    {
        $response = $this->operation(
            'getDefaultPriceType',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PriceTypeDto::class, $response);
    }

    /**
     * Получить тип цены по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `context/companysettings/pricetype/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET context/companysettings/pricetype/{id}` через Laravel transport.
     * 4. Возвращает ответ как `PriceTypeDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return PriceTypeDto
     */
    public function getPriceTypeById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\PriceTypeDto
    {
        $response = $this->operation(
            'getPriceTypeById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PriceTypeDto::class, $response);
    }

    /**
     * Получить список типов цен.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `context/companysettings/pricetype`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET context/companysettings/pricetype` через Laravel transport.
     * 4. Возвращает ответ как `PriceTypeDto`.
     *
     * @return PriceTypeDto
     */
    public function getPriceTypes(): \PkmStudio\MoySkladClient\DTOs\Generated\PriceTypeDto
    {
        $response = $this->operation(
            'getPriceTypes',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PriceTypeDto::class, $response);
    }

}
