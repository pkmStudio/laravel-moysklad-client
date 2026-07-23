<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\Counterparties\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AccountListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\AttributeMetaInfoListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\FileListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaListDto;
use PkmStudio\MoySkladClient\Api\Common\DTOs\MoySkladDtoCollection;

/**
 * DTO схемы `Counterparty` Remap 1.2.
 *
 * Хранит карточку контрагента: реквизиты, контакты, адреса, скидки, теги,
 * доп. поля, владельца, группу и metadata.
 */
final readonly class CounterpartyDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $actualAddressFull
     * @param array<string, mixed> $legalAddressFull
     * @param array<int, array<string, mixed>> $discounts
     * @param array<string, mixed> $group
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $bonusProgram
     * @param array<string, mixed> $priceType
     * @param array<string, mixed> $state
     * @param array<int, string> $tags
     * @param array<int, array<string, mixed>> $attributes
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $syncId = null,
        public ?string $accountId = null,
        public ?string $name = null,
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?bool $archived = null,
        public ?string $created = null,
        public ?string $updated = null,
        public ?string $description = null,
        public ?string $companyType = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $fax = null,
        public ?string $actualAddress = null,
        public array $actualAddressFull = [],
        public ?string $legalAddress = null,
        public array $legalAddressFull = [],
        public ?string $inn = null,
        public ?string $kpp = null,
        public ?string $ogrn = null,
        public ?string $ogrnip = null,
        public ?string $okpo = null,
        public ?string $certificateNumber = null,
        public ?string $certificateDate = null,
        public ?string $legalTitle = null,
        public ?string $legalFirstName = null,
        public ?string $legalLastName = null,
        public ?string $legalMiddleName = null,
        public ?string $birthDate = null,
        public ?string $sex = null,
        public ?string $discountCardNumber = null,
        public array $discounts = [],
        public ?bool $shared = null,
        public array $group = [],
        public array $owner = [],
        public ?float $salesAmount = null,
        public ?int $bonusPoints = null,
        public array $bonusProgram = [],
        public array $priceType = [],
        public array $state = [],
        public ?AccountListDto $accounts = null,
        public ?ContactPersonListDto $contactpersons = null,
        public ?NoteListDto $notes = null,
        public ?FileListDto $files = null,
        public array $tags = [],
        public array $attributes = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            syncId: isset($data['syncId']) ? (string) $data['syncId'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            externalCode: isset($data['externalCode']) ? (string) $data['externalCode'] : null,
            archived: isset($data['archived']) ? (bool) $data['archived'] : null,
            created: isset($data['created']) ? (string) $data['created'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            companyType: isset($data['companyType']) ? (string) $data['companyType'] : null,
            email: isset($data['email']) ? (string) $data['email'] : null,
            phone: isset($data['phone']) ? (string) $data['phone'] : null,
            fax: isset($data['fax']) ? (string) $data['fax'] : null,
            actualAddress: isset($data['actualAddress']) ? (string) $data['actualAddress'] : null,
            actualAddressFull: self::arrayValue($data, 'actualAddressFull'),
            legalAddress: isset($data['legalAddress']) ? (string) $data['legalAddress'] : null,
            legalAddressFull: self::arrayValue($data, 'legalAddressFull'),
            inn: isset($data['inn']) ? (string) $data['inn'] : null,
            kpp: isset($data['kpp']) ? (string) $data['kpp'] : null,
            ogrn: isset($data['ogrn']) ? (string) $data['ogrn'] : null,
            ogrnip: isset($data['ogrnip']) ? (string) $data['ogrnip'] : null,
            okpo: isset($data['okpo']) ? (string) $data['okpo'] : null,
            certificateNumber: isset($data['certificateNumber']) ? (string) $data['certificateNumber'] : null,
            certificateDate: isset($data['certificateDate']) ? (string) $data['certificateDate'] : null,
            legalTitle: isset($data['legalTitle']) ? (string) $data['legalTitle'] : null,
            legalFirstName: isset($data['legalFirstName']) ? (string) $data['legalFirstName'] : null,
            legalLastName: isset($data['legalLastName']) ? (string) $data['legalLastName'] : null,
            legalMiddleName: isset($data['legalMiddleName']) ? (string) $data['legalMiddleName'] : null,
            birthDate: isset($data['birthDate']) ? (string) $data['birthDate'] : null,
            sex: isset($data['sex']) ? (string) $data['sex'] : null,
            discountCardNumber: isset($data['discountCardNumber']) ? (string) $data['discountCardNumber'] : null,
            discounts: self::arrayValue($data, 'discounts'),
            shared: isset($data['shared']) ? (bool) $data['shared'] : null,
            group: self::arrayValue($data, 'group'),
            owner: self::arrayValue($data, 'owner'),
            salesAmount: isset($data['salesAmount']) ? (float) $data['salesAmount'] : null,
            bonusPoints: isset($data['bonusPoints']) ? (int) $data['bonusPoints'] : null,
            bonusProgram: self::arrayValue($data, 'bonusProgram'),
            priceType: self::arrayValue($data, 'priceType'),
            state: self::arrayValue($data, 'state'),
            accounts: isset($data['accounts']) && is_array($data['accounts']) ? AccountListDto::fromArray($data['accounts']) : null,
            contactpersons: isset($data['contactpersons']) && is_array($data['contactpersons'])
                ? ContactPersonListDto::fromArray($data['contactpersons'])
                : null,
            notes: isset($data['notes']) && is_array($data['notes']) ? NoteListDto::fromArray($data['notes']) : null,
            files: isset($data['files']) && is_array($data['files']) ? FileListDto::fromArray($data['files']) : null,
            tags: self::arrayValue($data, 'tags'),
            attributes: self::arrayValue($data, 'attributes'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'syncId',
                'accountId',
                'name',
                'code',
                'externalCode',
                'archived',
                'created',
                'updated',
                'description',
                'companyType',
                'email',
                'phone',
                'fax',
                'actualAddress',
                'actualAddressFull',
                'legalAddress',
                'legalAddressFull',
                'inn',
                'kpp',
                'ogrn',
                'ogrnip',
                'okpo',
                'certificateNumber',
                'certificateDate',
                'legalTitle',
                'legalFirstName',
                'legalLastName',
                'legalMiddleName',
                'birthDate',
                'sex',
                'discountCardNumber',
                'discounts',
                'shared',
                'group',
                'owner',
                'salesAmount',
                'bonusPoints',
                'bonusProgram',
                'priceType',
                'state',
                'accounts',
                'contactpersons',
                'notes',
                'files',
                'tags',
                'attributes',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'syncId' => $this->syncId,
            'accountId' => $this->accountId,
            'name' => $this->name,
            'code' => $this->code,
            'externalCode' => $this->externalCode,
            'archived' => $this->archived,
            'created' => $this->created,
            'updated' => $this->updated,
            'description' => $this->description,
            'companyType' => $this->companyType,
            'email' => $this->email,
            'phone' => $this->phone,
            'fax' => $this->fax,
            'actualAddress' => $this->actualAddress,
            'actualAddressFull' => $this->actualAddressFull,
            'legalAddress' => $this->legalAddress,
            'legalAddressFull' => $this->legalAddressFull,
            'inn' => $this->inn,
            'kpp' => $this->kpp,
            'ogrn' => $this->ogrn,
            'ogrnip' => $this->ogrnip,
            'okpo' => $this->okpo,
            'certificateNumber' => $this->certificateNumber,
            'certificateDate' => $this->certificateDate,
            'legalTitle' => $this->legalTitle,
            'legalFirstName' => $this->legalFirstName,
            'legalLastName' => $this->legalLastName,
            'legalMiddleName' => $this->legalMiddleName,
            'birthDate' => $this->birthDate,
            'sex' => $this->sex,
            'discountCardNumber' => $this->discountCardNumber,
            'discounts' => $this->discounts,
            'shared' => $this->shared,
            'group' => $this->group,
            'owner' => $this->owner,
            'salesAmount' => $this->salesAmount,
            'bonusPoints' => $this->bonusPoints,
            'bonusProgram' => $this->bonusProgram,
            'priceType' => $this->priceType,
            'state' => $this->state,
            'accounts' => $this->accounts?->toArray(),
            'contactpersons' => $this->contactpersons?->toArray(),
            'notes' => $this->notes?->toArray(),
            'files' => $this->files?->toArray(),
            'tags' => $this->tags,
            'attributes' => $this->attributes,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<mixed>
     */
    private static function arrayValue(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];
    }
}
