<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Documents\ProductionTasks\Contracts;

use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

interface ProductionTasksApiInterface extends MoySkladApiInterface
{

    /**
     * Создает дополнительное поле metadata для производственное задание через `createProductionTaskMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/productiontask/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoDto`.
     */
    public function createProductionTaskMetadataAttribute(
        AttributeMetaInfoDto $attribute
    ): AttributeMetaInfoDto;
    /**
     * Получает дополнительное поле metadata для производственное задание через `getProductionTaskMetadataAttribute`.
     *
     * Шаги:
     * 1. Собирает path `entity/productiontask/metadata/attributes` и подставляет path-параметры.
     * 2. Передает query-параметры и DTO payload, если они предусмотрены OpenAPI.
     * 3. Возвращает ответ как `AttributeMetaInfoListDto`.
     */
    public function getProductionTaskMetadataAttribute(
        int $limit = 1000,
        int $offset = 0
    ): AttributeMetaInfoListDto;
}
