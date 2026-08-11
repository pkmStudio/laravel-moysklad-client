<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Organizations\Contracts;

use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetadataDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;
use PkmStudio\MoySkladClient\Api\Dictionaries\Organizations\DTOs\OrganizationDto;
use PkmStudio\MoySkladClient\Api\Dictionaries\Organizations\DTOs\OrganizationListDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladApiInterface;

/**
 * Контракт SDK-style API для группы `dictionaries/organizations`.
 */
interface OrganizationsApiInterface extends MoySkladApiInterface
{
    /**
     * См. OrganizationsApi::getOrganizations().
     */
    public function getOrganizations(int $limit = 1000, int $offset = 0, ?string $search = null, \Stringable|string|null $filter = null, ?string $expand = null, ?string $order = null): OrganizationListDto;

    /**
     * См. OrganizationsApi::getOrganizationById().
     */
    public function getOrganizationById(string $id, ?string $expand = null): OrganizationDto;

    /**
     * См. OrganizationsApi::createOrganization().
     */
    public function createOrganization(OrganizationDto $organization, ?string $expand = null): OrganizationDto;

    /**
     * См. OrganizationsApi::createOrganizationsBatch().
     */
    public function createOrganizationsBatch(MoySkladDtoCollection $organizations, ?string $expand = null): MoySkladDtoCollection;

    /**
     * См. OrganizationsApi::updateOrganization().
     */
    public function updateOrganization(string $id, OrganizationDto $organization, ?string $expand = null): OrganizationDto;

    /**
     * См. OrganizationsApi::deleteOrganization().
     */
    public function deleteOrganization(string $id): void;

    /**
     * См. OrganizationsApi::deleteOrganizationsBatch().
     */
    public function deleteOrganizationsBatch(MoySkladDtoCollection $organizations): MoySkladDtoCollection;

    /**
     * См. OrganizationsApi::getOrganizationMetadata().
     */
    public function getOrganizationMetadata(?string $expand = null): MetadataDto;

    /**
     * См. OrganizationsApi::getOrganizationMetadataAttributes().
     */
    public function getOrganizationMetadataAttributes(int $limit = 1000, int $offset = 0): AttributeMetaInfoListDto;

    /**
     * См. OrganizationsApi::createOrganizationMetadataAttribute().
     */
    public function createOrganizationMetadataAttribute(AttributeMetaInfoDto $attribute): AttributeMetaInfoDto;

    /**
     * См. OrganizationsApi::getOrganizationMetadataAttributeById().
     */
    public function getOrganizationMetadataAttributeById(string $id): AttributeMetaInfoDto;

    /**
     * См. OrganizationsApi::updateOrganizationMetadataAttributeById().
     */
    public function updateOrganizationMetadataAttributeById(string $id, AttributeMetaInfoDto $attribute): AttributeMetaInfoDto;

    /**
     * См. OrganizationsApi::deleteOrganizationMetadataAttributeById().
     */
    public function deleteOrganizationMetadataAttributeById(string $id): void;

    /**
     * См. OrganizationsApi::getOrganizationAccounts().
     */
    public function getOrganizationAccounts(string $organizationId, int $limit = 1000, int $offset = 0): AccountListDto;

    /**
     * См. OrganizationsApi::updateOrganizationAccounts().
     */
    public function updateOrganizationAccounts(string $organizationId, AccountDto $account): AccountDto;

    /**
     * См. OrganizationsApi::deleteOrganizationAccountsBatch().
     */
    public function deleteOrganizationAccountsBatch(string $organizationId, MoySkladDtoCollection $accounts): MoySkladDtoCollection;

    /**
     * См. OrganizationsApi::getOrganizationAccountById().
     */
    public function getOrganizationAccountById(string $organizationId, string $accountId, ?string $expand = null): AccountDto;

    /**
     * См. OrganizationsApi::updateOrganizationAccount().
     */
    public function updateOrganizationAccount(string $organizationId, string $accountId, AccountDto $account, ?string $expand = null): AccountDto;

    /**
     * См. OrganizationsApi::deleteOrganizationAccount().
     */
    public function deleteOrganizationAccount(string $organizationId, string $accountId): void;
}
