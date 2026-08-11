<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Prepayments\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

interface PrepaymentsApiInterface extends MoySkladApiInterface
{

    /**
     * Создает дополнительное поле metadata для предоплату через `createPrepaymentMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/prepayment/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createPrepaymentMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
}
