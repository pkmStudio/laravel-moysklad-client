<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\Prepayments;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Documents\Common\AbstractDocumentsApi;
use PkmStudio\MoySkladClient\Api\Documents\Prepayments\Contracts\PrepaymentsApiInterface;
use PkmStudio\MoySkladClient\Enums\EntityType;

final readonly class PrepaymentsApi extends AbstractDocumentsApi implements PrepaymentsApiInterface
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
    ): AttributeMetaInfoDto {
        return $this->postDto(EntityType::Prepayment->endpoint().'/metadata'.'/attributes', $attribute, [], AttributeMetaInfoDto::class);
    }
}
