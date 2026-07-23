<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\Contracts;

use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs\CustomEntityDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs\CustomEntityElementDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs\CustomEntityElementListDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\CustomEntities\DTOs\CustomEntityMetadataDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/customentities`.
 */
interface CustomEntitiesApiInterface extends MoySkladApiInterface
{
    /**
     * Создает пользовательский справочник.
     */
    public function createCustomEntity(CustomEntityDto $customEntity): CustomEntityDto;

    /**
     * Обновляет пользовательский справочник по ID.
     */
    public function updateCustomEntity(string $id, CustomEntityDto $customEntity, ?string $expand = null): CustomEntityDto;

    /**
     * Удаляет пользовательский справочник по ID.
     */
    public function deleteCustomEntity(string $id): void;

    /**
     * Получает metadata пользовательского справочника.
     */
    public function getCustomEntityMetadata(string $id, ?string $expand = null): CustomEntityMetadataDto;

    /**
     * Получает элементы пользовательского справочника.
     */
    public function getCustomEntityElements(
        string $id,
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): CustomEntityElementListDto;

    /**
     * Создает элемент пользовательского справочника.
     */
    public function createCustomEntityElement(
        string $id,
        CustomEntityElementDto $element,
        ?string $expand = null,
    ): CustomEntityElementDto;

    /**
     * Получает элемент пользовательского справочника по ID.
     */
    public function getCustomEntityElementById(
        string $metadataId,
        string $id,
        ?string $expand = null,
    ): CustomEntityElementDto;

    /**
     * Обновляет элемент пользовательского справочника.
     */
    public function updateCustomEntityElement(
        string $metadataId,
        string $id,
        CustomEntityElementDto $element,
        ?string $expand = null,
    ): CustomEntityElementDto;

    /**
     * Удаляет элемент пользовательского справочника.
     */
    public function deleteCustomEntityElement(string $metadataId, string $id): void;
}
