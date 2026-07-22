<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Labels` из Remap 1.2.
 */
final readonly class LabelsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Запрос на печать этикеток и ценников.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/{type}/{id}/export`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/{type}/{id}/export` через Laravel transport.
     * 5. Возвращает JSON-ответ как массив.
     *
     * @param string $type Path-параметр `type`.
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `LabelPrintRequest`.
     * @return array<string, mixed>
     */
    public function printLabels(string $type, string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): array
    {
        $response = $this->operation(
            'printLabels',
            path: ['type' => $type, 'id' => $id],
            query: [],
            payload: $payload,
        );

        return $response;
    }

}
