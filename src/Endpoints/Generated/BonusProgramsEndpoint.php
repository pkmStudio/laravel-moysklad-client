<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `BonusPrograms` из Remap 1.2.
 */
final readonly class BonusProgramsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать бонусную программу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bonusprogram`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/bonusprogram` через Laravel transport.
     * 5. Возвращает ответ как `BonusProgramDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `BonusProgram`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BonusProgramDto
     */
    public function createBonusProgram(array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BonusProgramDto
    {
        $response = $this->operation(
            'createBonusProgram',
            path: [],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BonusProgramDto::class, $response);
    }

    /**
     * Удалить бонусную программу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bonusprogram/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/bonusprogram/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteBonusProgram(string $id): array
    {
        $response = $this->operation(
            'deleteBonusProgram',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить бонусные программы.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bonusprogram/delete`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/bonusprogram/delete` через Laravel transport.
     * 5. Возвращает ответ как `DeleteRowResultDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `BonusProgram`.
     * @return DeleteRowResultDto
     */
    public function deleteBonusProgramsBatch(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto
    {
        $response = $this->operation(
            'deleteBonusProgramsBatch',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DeleteRowResultDto::class, $response);
    }

    /**
     * Получить бонусную программу по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bonusprogram/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Выполняет `GET entity/bonusprogram/{id}` через Laravel transport.
     * 4. Возвращает ответ как `BonusProgramDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BonusProgramDto
     */
    public function getBonusProgramById(string $id, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BonusProgramDto
    {
        $response = $this->operation(
            'getBonusProgramById',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BonusProgramDto::class, $response);
    }

    /**
     * Получить список бонусных программ.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bonusprogram`.
     * 2. собирает query-параметры: `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 3. Выполняет `GET entity/bonusprogram` через Laravel transport.
     * 4. Возвращает ответ как `BonusProgramListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $search Query-параметр `search`.
     * @param string|MoySkladFilter|null $filter Query-параметр `filter`.
     * @param string|null $expand Query-параметр `expand`.
     * @param string|null $order Query-параметр `order`.
     * @return BonusProgramListDto
     */
    public function getBonusPrograms(int $limit = 1000, int $offset = 0, ?string $search = null, string|MoySkladFilter|null $filter = null, ?string $expand = null, ?string $order = null): \PkmStudio\MoySkladClient\DTOs\Generated\BonusProgramListDto
    {
        $response = $this->operation(
            'getBonusPrograms',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'search' => $search, 'filter' => $filter, 'expand' => $expand, 'order' => $order],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BonusProgramListDto::class, $response);
    }

    /**
     * Изменить бонусную программу.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/bonusprogram/{id}`.
     * 2. собирает query-параметры: `expand`.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/bonusprogram/{id}` через Laravel transport.
     * 5. Возвращает ответ как `BonusProgramDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `BonusProgram`.
     * @param string|null $expand Query-параметр `expand`.
     * @return BonusProgramDto
     */
    public function updateBonusProgram(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\BonusProgramDto
    {
        $response = $this->operation(
            'updateBonusProgram',
            path: ['id' => $id],
            query: ['expand' => $expand],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\BonusProgramDto::class, $response);
    }

}
