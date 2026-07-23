<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\AccumulationDiscountDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\DiscountDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\DiscountListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\PersonalDiscountDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Discounts\DTOs\SpecialPriceDiscountDto;

/**
 * Контракт SDK-style API для группы `dictionaries/discounts`.
 */
interface DiscountsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список скидок всех типов.
     */
    public function getDiscounts(int $limit = 1000, int $offset = 0, ?string $expand = null): DiscountListDto;

    /**
     * Изменяет округление копеек по ID общей скидки.
     */
    public function updateDiscountRoundingById(string $id, DiscountDto $discount): DiscountDto;

    /**
     * Создает персональную скидку.
     */
    public function createPersonalDiscount(PersonalDiscountDto $discount): PersonalDiscountDto;

    /**
     * Получает персональную скидку по ID.
     */
    public function getPersonalDiscountById(string $id): PersonalDiscountDto;

    /**
     * Обновляет персональную скидку по ID.
     */
    public function updatePersonalDiscount(string $id, PersonalDiscountDto $discount): PersonalDiscountDto;

    /**
     * Удаляет персональную скидку по ID.
     */
    public function deletePersonalDiscount(string $id): void;

    /**
     * Создает накопительную скидку.
     */
    public function createAccumulationDiscount(AccumulationDiscountDto $discount): AccumulationDiscountDto;

    /**
     * Получает накопительную скидку по ID.
     */
    public function getAccumulationDiscountById(string $id): AccumulationDiscountDto;

    /**
     * Обновляет накопительную скидку по ID.
     */
    public function updateAccumulationDiscount(string $id, AccumulationDiscountDto $discount): AccumulationDiscountDto;

    /**
     * Удаляет накопительную скидку по ID.
     */
    public function deleteAccumulationDiscount(string $id): void;

    /**
     * Создает специальную цену.
     */
    public function createSpecialPriceDiscount(SpecialPriceDiscountDto $discount): SpecialPriceDiscountDto;

    /**
     * Получает специальную цену по ID.
     */
    public function getSpecialPriceDiscountById(string $id): SpecialPriceDiscountDto;

    /**
     * Обновляет специальную цену по ID.
     */
    public function updateSpecialPriceDiscount(string $id, SpecialPriceDiscountDto $discount): SpecialPriceDiscountDto;

    /**
     * Удаляет специальную цену по ID.
     */
    public function deleteSpecialPriceDiscount(string $id): void;
}
