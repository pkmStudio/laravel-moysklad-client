<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Discounts;

use PkmStudio\MoySkladClient\Contracts\MoySkladClientInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\Contracts\DiscountsApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\AccumulationDiscountDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\DiscountDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\DiscountListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\PersonalDiscountDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\SpecialPriceDiscountDto;
use PkmStudio\MoySkladClient\Enums\EntityType;
use PkmStudio\MoySkladClient\Http\MoySkladRequest;

final readonly class DiscountsApi implements DiscountsApiInterface
{
    public function __construct(
        private MoySkladClientInterface $client,
    ) {}

    /**
     * Получает список скидок всех типов.
     *
     * Шаги:
     * 1. Собирает query-параметры `limit`, `offset`, `expand`.
     * 2. Выполняет `GET entity/discount` через Laravel transport.
     * 3. Возвращает ответ как `DiscountListDto` с mixed-строками скидок в `rows`.
     *
     * @return DiscountListDto
     */
    public function getDiscounts(int $limit = 1000, int $offset = 0, ?string $expand = null): DiscountListDto
    {
        $response = $this->client->send(MoySkladRequest::get(
            EntityType::Discount->endpoint(),
            $this->query([
                'limit' => $limit,
                'offset' => $offset,
                'expand' => $expand,
            ]),
        ));

        return DiscountListDto::fromArray($response->array());
    }

    /**
     * Изменяет округление копеек по ID общей скидки.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/discount/{id}`.
     * 2. Сериализует `DiscountDto` в JSON payload.
     * 3. Выполняет `PUT entity/discount/{id}`.
     * 4. Возвращает обновленную скидку как `DiscountDto`.
     *
     * @return DiscountDto
     */
    public function updateDiscountRoundingById(string $id, DiscountDto $discount): DiscountDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::Discount->endpoint()."/{$id}",
            $discount,
        ));

        return DiscountDto::fromArray($response->array());
    }

    /**
     * Создает персональную скидку.
     *
     * Шаги:
     * 1. Принимает `PersonalDiscountDto` с полями персональной скидки.
     * 2. Выполняет `POST entity/personaldiscount`.
     * 3. Возвращает созданную скидку как `PersonalDiscountDto`.
     *
     * @return PersonalDiscountDto
     */
    public function createPersonalDiscount(PersonalDiscountDto $discount): PersonalDiscountDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::PersonalDiscount->endpoint(),
            $discount,
        ));

        return PersonalDiscountDto::fromArray($response->array());
    }

    /**
     * Получает персональную скидку по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/personaldiscount/{id}`.
     * 2. Выполняет GET-запрос через Laravel transport.
     * 3. Возвращает ответ как `PersonalDiscountDto`.
     *
     * @return PersonalDiscountDto
     */
    public function getPersonalDiscountById(string $id): PersonalDiscountDto
    {
        $response = $this->client->send(MoySkladRequest::get(EntityType::PersonalDiscount->endpoint()."/{$id}"));

        return PersonalDiscountDto::fromArray($response->array());
    }

    /**
     * Обновляет персональную скидку по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/personaldiscount/{id}`.
     * 2. Сериализует `PersonalDiscountDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `PersonalDiscountDto`.
     *
     * @return PersonalDiscountDto
     */
    public function updatePersonalDiscount(string $id, PersonalDiscountDto $discount): PersonalDiscountDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::PersonalDiscount->endpoint()."/{$id}",
            $discount,
        ));

        return PersonalDiscountDto::fromArray($response->array());
    }

    /**
     * Удаляет персональную скидку по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/personaldiscount/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deletePersonalDiscount(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::PersonalDiscount->endpoint()."/{$id}"));
    }

    /**
     * Создает накопительную скидку.
     *
     * Шаги:
     * 1. Принимает `AccumulationDiscountDto` с полями накопительной скидки.
     * 2. Выполняет `POST entity/accumulationdiscount`.
     * 3. Возвращает созданную скидку как `AccumulationDiscountDto`.
     *
     * @return AccumulationDiscountDto
     */
    public function createAccumulationDiscount(AccumulationDiscountDto $discount): AccumulationDiscountDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::AccumulationDiscount->endpoint(),
            $discount,
        ));

        return AccumulationDiscountDto::fromArray($response->array());
    }

    /**
     * Получает накопительную скидку по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/accumulationdiscount/{id}`.
     * 2. Выполняет GET-запрос через Laravel transport.
     * 3. Возвращает ответ как `AccumulationDiscountDto`.
     *
     * @return AccumulationDiscountDto
     */
    public function getAccumulationDiscountById(string $id): AccumulationDiscountDto
    {
        $response = $this->client->send(MoySkladRequest::get(EntityType::AccumulationDiscount->endpoint()."/{$id}"));

        return AccumulationDiscountDto::fromArray($response->array());
    }

    /**
     * Обновляет накопительную скидку по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/accumulationdiscount/{id}`.
     * 2. Сериализует `AccumulationDiscountDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `AccumulationDiscountDto`.
     *
     * @return AccumulationDiscountDto
     */
    public function updateAccumulationDiscount(string $id, AccumulationDiscountDto $discount): AccumulationDiscountDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::AccumulationDiscount->endpoint()."/{$id}",
            $discount,
        ));

        return AccumulationDiscountDto::fromArray($response->array());
    }

    /**
     * Удаляет накопительную скидку по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/accumulationdiscount/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteAccumulationDiscount(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::AccumulationDiscount->endpoint()."/{$id}"));
    }

    /**
     * Создает специальную цену.
     *
     * Шаги:
     * 1. Принимает `SpecialPriceDiscountDto` с полями специальной цены.
     * 2. Выполняет `POST entity/specialpricediscount`.
     * 3. Возвращает созданную специальную цену как `SpecialPriceDiscountDto`.
     *
     * @return SpecialPriceDiscountDto
     */
    public function createSpecialPriceDiscount(SpecialPriceDiscountDto $discount): SpecialPriceDiscountDto
    {
        $response = $this->client->send(MoySkladRequest::post(
            EntityType::SpecialPriceDiscount->endpoint(),
            $discount,
        ));

        return SpecialPriceDiscountDto::fromArray($response->array());
    }

    /**
     * Получает специальную цену по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/specialpricediscount/{id}`.
     * 2. Выполняет GET-запрос через Laravel transport.
     * 3. Возвращает ответ как `SpecialPriceDiscountDto`.
     *
     * @return SpecialPriceDiscountDto
     */
    public function getSpecialPriceDiscountById(string $id): SpecialPriceDiscountDto
    {
        $response = $this->client->send(MoySkladRequest::get(EntityType::SpecialPriceDiscount->endpoint()."/{$id}"));

        return SpecialPriceDiscountDto::fromArray($response->array());
    }

    /**
     * Обновляет специальную цену по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/specialpricediscount/{id}`.
     * 2. Сериализует `SpecialPriceDiscountDto` в JSON payload.
     * 3. Выполняет PUT-запрос и возвращает `SpecialPriceDiscountDto`.
     *
     * @return SpecialPriceDiscountDto
     */
    public function updateSpecialPriceDiscount(string $id, SpecialPriceDiscountDto $discount): SpecialPriceDiscountDto
    {
        $response = $this->client->send(MoySkladRequest::put(
            EntityType::SpecialPriceDiscount->endpoint()."/{$id}",
            $discount,
        ));

        return SpecialPriceDiscountDto::fromArray($response->array());
    }

    /**
     * Удаляет специальную цену по ID.
     *
     * Шаги:
     * 1. Подставляет `$id` в `entity/specialpricediscount/{id}`.
     * 2. Выполняет DELETE-запрос.
     * 3. Не возвращает тело ответа.
     */
    public function deleteSpecialPriceDiscount(string $id): void
    {
        $this->client->send(MoySkladRequest::delete(EntityType::SpecialPriceDiscount->endpoint()."/{$id}"));
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    private function query(array $query): array
    {
        return array_filter($query, static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}
