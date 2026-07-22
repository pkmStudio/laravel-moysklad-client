<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `VariantCharacteristics` из Remap 1.2.
 */
final readonly class VariantCharacteristicsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать Характеристику модификаций.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/variant/metadata/characteristics`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/variant/metadata/characteristics` через Laravel transport.
     * 5. Возвращает ответ как `VariantCharacteristicDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `VariantCharacteristic`.
     * @return VariantCharacteristicDto
     */
    public function createVariantCharacteristic(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\VariantCharacteristicDto
    {
        $response = $this->operation(
            'createVariantCharacteristic',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\VariantCharacteristicDto::class, $response);
    }

    /**
     * Получить Характеристику модификаций.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/variant/metadata/characteristics/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/variant/metadata/characteristics/{id}` через Laravel transport.
     * 4. Возвращает ответ как `VariantCharacteristicDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return VariantCharacteristicDto
     */
    public function getVariantCharacteristicById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\VariantCharacteristicDto
    {
        $response = $this->operation(
            'getVariantCharacteristicById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\VariantCharacteristicDto::class, $response);
    }

    /**
     * Получить список Характеристики модификаций.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/variant/metadata/characteristics`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/variant/metadata/characteristics` через Laravel transport.
     * 4. Возвращает ответ как `MetaDto`.
     *
     * @return MetaDto
     */
    public function getVariantCharacteristics(): \PkmStudio\MoySkladClient\DTOs\Generated\MetaDto
    {
        $response = $this->operation(
            'getVariantCharacteristics',
            path: [],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\MetaDto::class, $response);
    }

}
