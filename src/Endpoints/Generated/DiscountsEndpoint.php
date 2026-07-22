<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Endpoints\Generated;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Filters\MoySkladFilter;

/**
 * Endpoint группы `Discounts` из Remap 1.2.
 */
final readonly class DiscountsEndpoint extends AbstractGeneratedEndpoint
{
    /**
     * Создать накопительную скидку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/accumulationdiscount`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/accumulationdiscount` через Laravel transport.
     * 5. Возвращает ответ как `AccumulationDiscountDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AccumulationDiscount`.
     * @return AccumulationDiscountDto
     */
    public function createAccumulationDiscount(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AccumulationDiscountDto
    {
        $response = $this->operation(
            'createAccumulationDiscount',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AccumulationDiscountDto::class, $response);
    }

    /**
     * Создать персональную скидку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/personaldiscount`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/personaldiscount` через Laravel transport.
     * 5. Возвращает ответ как `PersonalDiscountDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `PersonalDiscount`.
     * @return PersonalDiscountDto
     */
    public function createPersonalDiscount(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\PersonalDiscountDto
    {
        $response = $this->operation(
            'createPersonalDiscount',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PersonalDiscountDto::class, $response);
    }

    /**
     * Создать специальную цену (specialpricediscount).
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/specialpricediscount`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `POST entity/specialpricediscount` через Laravel transport.
     * 5. Возвращает ответ как `SpecialPriceDiscountDto`.
     *
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `SpecialPriceDiscount`.
     * @return SpecialPriceDiscountDto
     */
    public function createSpecialPriceDiscount(array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\SpecialPriceDiscountDto
    {
        $response = $this->operation(
            'createSpecialPriceDiscount',
            path: [],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SpecialPriceDiscountDto::class, $response);
    }

    /**
     * Удалить накопительную скидку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/accumulationdiscount/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/accumulationdiscount/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteAccumulationDiscount(string $id): array
    {
        $response = $this->operation(
            'deleteAccumulationDiscount',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить персональную скидку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/personaldiscount/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/personaldiscount/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deletePersonalDiscount(string $id): array
    {
        $response = $this->operation(
            'deletePersonalDiscount',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Удалить специальную цену.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/specialpricediscount/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `DELETE entity/specialpricediscount/{id}` через Laravel transport.
     * 4. Возвращает JSON-ответ как массив.
     *
     * @param string $id Path-параметр `id`.
     * @return array<string, mixed>
     */
    public function deleteSpecialPriceDiscount(string $id): array
    {
        $response = $this->operation(
            'deleteSpecialPriceDiscount',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $response;
    }

    /**
     * Получить накопительную скидку по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/accumulationdiscount/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/accumulationdiscount/{id}` через Laravel transport.
     * 4. Возвращает ответ как `AccumulationDiscountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return AccumulationDiscountDto
     */
    public function getAccumulationDiscountById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\AccumulationDiscountDto
    {
        $response = $this->operation(
            'getAccumulationDiscountById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AccumulationDiscountDto::class, $response);
    }

    /**
     * Получить список скидок.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/discount`.
     * 2. собирает query-параметры: `limit`, `offset`, `expand`.
     * 3. Выполняет `GET entity/discount` через Laravel transport.
     * 4. Возвращает ответ как `DiscountListDto`.
     *
     * @param int $limit Query-параметр `limit`.
     * @param int $offset Query-параметр `offset`.
     * @param string|null $expand Query-параметр `expand`.
     * @return DiscountListDto
     */
    public function getDiscounts(int $limit = 1000, int $offset = 0, ?string $expand = null): \PkmStudio\MoySkladClient\DTOs\Generated\DiscountListDto
    {
        $response = $this->operation(
            'getDiscounts',
            path: [],
            query: ['limit' => $limit, 'offset' => $offset, 'expand' => $expand],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DiscountListDto::class, $response);
    }

    /**
     * Получить персональную скидку по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/personaldiscount/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/personaldiscount/{id}` через Laravel transport.
     * 4. Возвращает ответ как `PersonalDiscountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return PersonalDiscountDto
     */
    public function getPersonalDiscountById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\PersonalDiscountDto
    {
        $response = $this->operation(
            'getPersonalDiscountById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PersonalDiscountDto::class, $response);
    }

    /**
     * Получить специальную цену по ID.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/specialpricediscount/{id}`.
     * 2. не передает query-параметры.
     * 3. Выполняет `GET entity/specialpricediscount/{id}` через Laravel transport.
     * 4. Возвращает ответ как `SpecialPriceDiscountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @return SpecialPriceDiscountDto
     */
    public function getSpecialPriceDiscountById(string $id): \PkmStudio\MoySkladClient\DTOs\Generated\SpecialPriceDiscountDto
    {
        $response = $this->operation(
            'getSpecialPriceDiscountById',
            path: ['id' => $id],
            query: [],
            payload: null,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SpecialPriceDiscountDto::class, $response);
    }

    /**
     * Изменить накопительную скидку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/accumulationdiscount/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/accumulationdiscount/{id}` через Laravel transport.
     * 5. Возвращает ответ как `AccumulationDiscountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `AccumulationDiscount`.
     * @return AccumulationDiscountDto
     */
    public function updateAccumulationDiscount(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\AccumulationDiscountDto
    {
        $response = $this->operation(
            'updateAccumulationDiscount',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\AccumulationDiscountDto::class, $response);
    }

    /**
     * Изменить округление копеек.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/discount/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/discount/{id}` через Laravel transport.
     * 5. Возвращает ответ как `DiscountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `Discount`.
     * @return DiscountDto
     */
    public function updateDiscountRoundingById(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\DiscountDto
    {
        $response = $this->operation(
            'updateDiscountRoundingById',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\DiscountDto::class, $response);
    }

    /**
     * Изменить персональную скидку.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/personaldiscount/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/personaldiscount/{id}` через Laravel transport.
     * 5. Возвращает ответ как `PersonalDiscountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `PersonalDiscount`.
     * @return PersonalDiscountDto
     */
    public function updatePersonalDiscount(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\PersonalDiscountDto
    {
        $response = $this->operation(
            'updatePersonalDiscount',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\PersonalDiscountDto::class, $response);
    }

    /**
     * Изменить специальную цену.
     *
     * Шаги:
     * 1. Подставляет path-параметры в `entity/specialpricediscount/{id}`.
     * 2. не передает query-параметры.
     * 3. Сериализует payload DTO/collection/array в JSON-ready структуру.
     * 4. Выполняет `PUT entity/specialpricediscount/{id}` через Laravel transport.
     * 5. Возвращает ответ как `SpecialPriceDiscountDto`.
     *
     * @param string $id Path-параметр `id`.
     * @param array<string, mixed>|MoySkladDtoInterface|MoySkladDtoCollection $payload Payload схемы `SpecialPriceDiscount`.
     * @return SpecialPriceDiscountDto
     */
    public function updateSpecialPriceDiscount(string $id, array|MoySkladDtoInterface|MoySkladDtoCollection $payload): \PkmStudio\MoySkladClient\DTOs\Generated\SpecialPriceDiscountDto
    {
        $response = $this->operation(
            'updateSpecialPriceDiscount',
            path: ['id' => $id],
            query: [],
            payload: $payload,
        );

        return $this->dto(\PkmStudio\MoySkladClient\DTOs\Generated\SpecialPriceDiscountDto::class, $response);
    }

}
