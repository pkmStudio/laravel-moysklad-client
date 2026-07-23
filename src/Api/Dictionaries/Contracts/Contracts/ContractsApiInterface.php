<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\DeleteResultDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Common\DTOs\StateDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\DTOs\ContractDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Contracts\DTOs\ContractListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/contracts`.
 */
interface ContractsApiInterface extends MoySkladApiInterface
{
    public function getContracts(
        int $limit = 1000,
        int $offset = 0,
        ?string $search = null,
        string|\Stringable|null $filter = null,
        ?string $expand = null,
        ?string $order = null,
    ): ContractListDto;

    public function createContract(ContractDto $contract, ?string $expand = null): ContractDto;

    /**
     * @param MoySkladDtoCollection<ContractDto> $contracts
     * @return MoySkladDtoCollection<ContractDto>
     */
    public function createContractsBatch(MoySkladDtoCollection $contracts, ?string $expand = null): MoySkladDtoCollection;

    public function getContractById(string $id, ?string $expand = null): ContractDto;

    public function updateContract(string $id, ContractDto $contract, ?string $expand = null): ContractDto;

    public function deleteContract(string $id): void;

    /**
     * @param MoySkladDtoCollection<ContractDto> $contracts
     * @return MoySkladDtoCollection<DeleteResultDto>
     */
    public function deleteContractsBatch(MoySkladDtoCollection $contracts): MoySkladDtoCollection;

    public function getContractMetadata(): MetadataDto;

    public function getContractMetadataAttributes(int $limit = 1000, int $offset = 0): AttributeMetaInfoListDto;

    public function createContractMetadataAttribute(AttributeMetaInfoDto $attribute): AttributeMetaInfoDto;

    public function getContractMetadataAttributeById(string $id): AttributeMetaInfoDto;

    public function updateContractMetadataAttribute(string $id, AttributeMetaInfoDto $attribute): AttributeMetaInfoDto;

    public function deleteContractMetadataAttribute(string $id): void;

    public function getContractMetadataStateById(string $id): StateDto;

    public function updateContractMetadataStateById(string $id, StateDto $state): StateDto;

    public function deleteContractMetadataStateById(string $id): void;
}
