<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\PriceTypes;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\PriceTypes\Contracts\PriceTypesApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\PriceTypes\DTOs\PriceTypeDto;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class PriceTypesApi implements PriceTypesApiInterface
{
    private const string ENDPOINT = 'context/companysettings/pricetype';

    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает все типы цен.
     *
     * Шаги:
     * 1. Выполняет `GET context/companysettings/pricetype` через Laravel transport.
     * 2. Гидратирует каждый элемент массива в `PriceTypeDto`.
     * 3. Возвращает коллекцию типов цен.
     *
     * @return MoySkladDtoCollection<PriceTypeDto>
     */
    public function getPriceTypes(): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::get(self::ENDPOINT));

        return MoySkladDtoCollection::fromBatchRows(PriceTypeDto::class, $response->array());
    }

    /**
     * Создает или обновляет типы цен пачкой.
     *
     * Шаги:
     * 1. Принимает коллекцию `PriceTypeDto`.
     * 2. Выполняет `POST context/companysettings/pricetype`.
     * 3. Возвращает результат как коллекцию `PriceTypeDto`.
     *
     * @return MoySkladDtoCollection<PriceTypeDto>
     */
    public function createPriceTypesBatch(MoySkladDtoCollection $priceTypes): MoySkladDtoCollection
    {
        $response = $this->client->send(MoySkladRequest::post(
            self::ENDPOINT,
            $priceTypes,
        ));

        return MoySkladDtoCollection::fromBatchRows(PriceTypeDto::class, $response->array());
    }

    /**
     * Получает тип цены по умолчанию.
     *
     * Шаги:
     * 1. Выполняет `GET context/companysettings/pricetype/default`.
     * 2. Гидратирует ответ в `PriceTypeDto`.
     * 3. Возвращает тип цены по умолчанию.
     *
     * @return PriceTypeDto
     */
    public function getDefaultPriceType(): PriceTypeDto
    {
        $response = $this->client->send(MoySkladRequest::get(self::ENDPOINT.'/default'));

        return PriceTypeDto::fromArray($response->array());
    }

    /**
     * Получает тип цены по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `context/companysettings/pricetype/{id}`.
     * 2. Выполняет `GET`.
     * 3. Возвращает ответ как `PriceTypeDto`.
     *
     * @return PriceTypeDto
     */
    public function getPriceTypeById(string $id): PriceTypeDto
    {
        $response = $this->client->send(MoySkladRequest::get(self::ENDPOINT."/{$id}"));

        return PriceTypeDto::fromArray($response->array());
    }
}
