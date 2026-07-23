<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\DTOs\ConsignmentDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Consignments\DTOs\ConsignmentListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/consignments`.
 */
interface ConsignmentsApiInterface extends MoySkladApiInterface
{
    /**
     * Получает список партий.
     */
    public function getConsignments(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ConsignmentListDto;

    /**
     * Создает партию.
     */
    public function createConsignment(ConsignmentDto $consignment, ?string $expand = null): ConsignmentDto;

    /**
     * Создает или обновляет партии пачкой.
     *
     * @param MoySkladDtoCollection<ConsignmentDto> $consignments
     * @return MoySkladDtoCollection<ConsignmentDto>
     */
    public function createConsignmentsBatch(
        MoySkladDtoCollection $consignments,
        ?string $expand = null,
    ): MoySkladDtoCollection;

    /**
     * Получает партию по ID.
     */
    public function getConsignmentById(string $id, ?string $expand = null): ConsignmentDto;

    /**
     * Обновляет партию по ID.
     */
    public function updateConsignment(
        string $id,
        ConsignmentDto $consignment,
        ?string $expand = null,
    ): ConsignmentDto;

    /**
     * Удаляет партию по ID.
     */
    public function deleteConsignment(string $id): void;

    /**
     * Удаляет партии пачкой по meta-ссылкам.
     *
     * @param MoySkladDtoCollection<ConsignmentDto> $consignments
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteConsignmentsBatch(MoySkladDtoCollection $consignments): MoySkladDtoCollection;

    /**
     * Получает metadata партий.
     */
    public function getConsignmentMetadata(): MetadataDto;

    /**
     * Получает metadata доп. полей партий.
     */
    public function getConsignmentMetadataAttributes(int $limit = 1000, int $offset = 0): AttributeMetaInfoListDto;

    /**
     * Создает metadata доп. поле партии.
     */
    public function createConsignmentMetadataAttribute(AttributeMetaInfoDto $attribute): AttributeMetaInfoDto;

    /**
     * Получает metadata доп. поле партии по ID.
     */
    public function getConsignmentMetadataAttributeById(string $id): AttributeMetaInfoDto;

    /**
     * Обновляет metadata доп. поле партии.
     */
    public function updateConsignmentMetadataAttribute(
        string $id,
        AttributeMetaInfoDto $attribute,
    ): AttributeMetaInfoDto;

    /**
     * Удаляет metadata доп. поле партии.
     */
    public function deleteConsignmentMetadataAttribute(string $id): void;
}
