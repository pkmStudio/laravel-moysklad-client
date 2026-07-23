<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Assortments;

use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\Contracts\AssortmentsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs\AssortmentListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Assortments\DTOs\AssortmentSettingsDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class AssortmentsApi implements AssortmentsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список ассортимента.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `search`, `filter`, `expand`, `order`, `groupBy`, `stockMode`, `quantityMode`.
     * 2. Выполняет `GET entity/assortment` через Laravel transport.
     * 3. Возвращает ответ как `AssortmentListDto` с коллекцией `AssortmentDto` в `rows`.
     *
     * @return AssortmentListDto
     */
    public function getAssortment(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
        ?string $groupBy = null,
        ?string $stockMode = null,
        ?string $quantityMode = null,
    ): AssortmentListDto {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Assortment->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'search' => $search,
                'filter' => $filter,
                'expand' => $expand,
                'order' => $order,
                'groupBy' => $groupBy,
                'stockMode' => $stockMode,
                'quantityMode' => $quantityMode,
            ]),
        ));

        return AssortmentListDto::fromArray($response->array());
    }

    /**
     * Удаляет позиции ассортимента пачкой по meta-ссылкам.
     *
     * Шаги:
     * 1. Принимает коллекцию DTO с `meta` удаляемых позиций ассортимента.
     * 2. Выполняет `POST entity/assortment/delete`.
     * 3. Возвращает результат удаления по каждой строке как `DeleteResultDto`.
     *
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteAssortmentPositionsBatch(MoySkladDtoCollection $assortment): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::Assortment->endpoint().'/delete',
            $assortment,
        ));

        return MoySkladDtoCollection::fromRows(DeleteResultDto::class, $response->array());
    }

    /**
     * Получает настройки ассортимента.
     *
     * Шаги:
     * 1. Выполняет `GET entity/assortment/settings`.
     * 2. Гидратирует вложенные `barcodeRules` и `uniqueCodeRules`.
     * 3. Возвращает ответ как `AssortmentSettingsDto`.
     *
     * @return AssortmentSettingsDto
     */
    public function getAssortmentSettings(): AssortmentSettingsDto
    {
        $response = $this->client->send(MoySkladRequest::get(EntityType::Assortment->endpoint().'/settings'));

        return AssortmentSettingsDto::fromArray($response->array());
    }

    /**
     * Обновляет настройки ассортимента.
     *
     * Шаги:
     * 1. Принимает `AssortmentSettingsDto` с настройками справочника товаров.
     * 2. Выполняет `PUT entity/assortment/settings`.
     * 3. Возвращает обновленные настройки как `AssortmentSettingsDto`.
     *
     * @return AssortmentSettingsDto
     */
    public function updateAssortmentSettings(AssortmentSettingsDto $settings): AssortmentSettingsDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Assortment->endpoint().'/settings',
            $settings,
        ));

        return AssortmentSettingsDto::fromArray($response->array());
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
