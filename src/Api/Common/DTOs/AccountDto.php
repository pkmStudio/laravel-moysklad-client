<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Common\DTOs;

use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `Account` Remap 1.2.
 *
 * Хранит банковские реквизиты счета контрагента или юрлица: номер счета, банк,
 * БИК, корреспондентский счет, валюту и служебные метаданные.
 */
final readonly class AccountDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $currency
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $updated = null,
        public ?bool $isDefault = null,
        public ?string $accountNumber = null,
        public ?string $bankName = null,
        public ?string $bankLocation = null,
        public ?string $correspondentAccount = null,
        public ?string $bic = null,
        public array $currency = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountId: isset($data['accountId']) ? (string) $data['accountId'] : null,
            updated: isset($data['updated']) ? (string) $data['updated'] : null,
            isDefault: isset($data['isDefault']) ? (bool) $data['isDefault'] : null,
            accountNumber: isset($data['accountNumber']) ? (string) $data['accountNumber'] : null,
            bankName: isset($data['bankName']) ? (string) $data['bankName'] : null,
            bankLocation: isset($data['bankLocation']) ? (string) $data['bankLocation'] : null,
            correspondentAccount: isset($data['correspondentAccount']) ? (string) $data['correspondentAccount'] : null,
            bic: isset($data['bic']) ? (string) $data['bic'] : null,
            currency: self::arrayValue($data, 'currency'),
            additionalProperties: array_diff_key($data, array_flip([
                'meta',
                'id',
                'accountId',
                'updated',
                'isDefault',
                'accountNumber',
                'bankName',
                'bankLocation',
                'correspondentAccount',
                'bic',
                'currency',
            ])),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'updated' => $this->updated,
            'isDefault' => $this->isDefault,
            'accountNumber' => $this->accountNumber,
            'bankName' => $this->bankName,
            'bankLocation' => $this->bankLocation,
            'correspondentAccount' => $this->correspondentAccount,
            'bic' => $this->bic,
            'currency' => $this->currency,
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
