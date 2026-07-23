<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\Contracts\BonusProgramsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\DTOs\BonusProgramDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\BonusPrograms\DTOs\BonusProgramListDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class BonusProgramsApi implements BonusProgramsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список бонусных программ.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`.
     * 2. Выполняет `GET entity/bonusprogram` через Laravel transport.
     * 3. Возвращает ответ как `BonusProgramListDto` с коллекцией `BonusProgramDto` в `rows`.
     *
     * @return BonusProgramListDto
     */
    public function getBonusPrograms(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): BonusProgramListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::BonusProgram->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
            ]),
        ));

        return BonusProgramListDto::fromArray($response->array());
    }

    /**
     * Получает бонусную программу по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/bonusprogram/{id}`.
     * 2. Передает query-параметр `expand`, если он задан.
     * 3. Возвращает ответ как `BonusProgramDto`.
     *
     * @return BonusProgramDto
     */
    public function getBonusProgramById(string $id, ?string $expand = null): BonusProgramDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::BonusProgram->endpoint()."/{$id}",
            $this->query(['expand' => $expand]),
        ));

        return BonusProgramDto::fromArray($response->array());
    }

    /**
     * Создает бонусную программу.
     *
     * Шаги:
     * 1. Принимает `BonusProgramDto` с полями бонусной программы.
     * 2. Сериализует DTO в JSON payload.
     * 3. Выполняет `POST entity/bonusprogram`.
     * 4. Возвращает созданную бонусную программу как `BonusProgramDto`.
     *
     * @return BonusProgramDto
     */
    public function createBonusProgram(BonusProgramDto $bonusProgram, ?string $expand = null): BonusProgramDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::BonusProgram->endpoint(),
            $bonusProgram,
            $this->query(['expand' => $expand]),
        ));

        return BonusProgramDto::fromArray($response->array());
    }

    /**
     * Обновляет бонусную программу по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/bonusprogram/{id}`.
     * 2. Сериализует `BonusProgramDto` в JSON payload.
     * 3. Выполняет `PUT entity/bonusprogram/{id}`.
     * 4. Возвращает обновленную бонусную программу как `BonusProgramDto`.
     *
     * @return BonusProgramDto
     */
    public function updateBonusProgram(string $id, BonusProgramDto $bonusProgram, ?string $expand = null): BonusProgramDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::BonusProgram->endpoint()."/{$id}",
            $bonusProgram,
            $this->query(['expand' => $expand]),
        ));

        return BonusProgramDto::fromArray($response->array());
    }

    /**
     * Удаляет бонусную программу по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/bonusprogram/{id}`.
     * 2. Выполняет `DELETE entity/bonusprogram/{id}`.
     * 3. Не возвращает тело ответа.
     */
    public function deleteBonusProgram(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::BonusProgram->endpoint()."/{$id}"));
    }

    /**
     * Удаляет бонусные программы пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых бонусных программ.
     * 2. Выполняет `POST entity/bonusprogram/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @param MoySkladDtoCollection<BonusProgramDto> $bonusPrograms
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteBonusProgramsBatch(MoySkladDtoCollection $bonusPrograms): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::BonusProgram->endpoint().'/delete',
            $bonusPrograms,
        ));

        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $response->array());
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    private function query(array $query): array
    {
        return array_filter(array_map(
            static fn (mixed $value): mixed => $value instanceof \Stringable ? (string) $value : $value,
            $query,
        ), static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}
