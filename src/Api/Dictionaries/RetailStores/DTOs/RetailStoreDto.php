<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Api\Dictionaries\RetailStores\DTOs;

use PkmStudio\MoySkladClient\Api\Common\DTOs\MetaDto;
use PkmStudio\MoySkladClient\Contracts\MoySkladDtoInterface;

/**
 * DTO схемы `RetailStore` Remap 1.2.
 *
 * Хранит точку продаж: реквизиты, связи с юрлицом/складом/отделом, окружение кассы,
 * налоговые режимы, настройки продаж, QR/acquire-поля, кассиров и мастер-кассы.
 */
final readonly class RetailStoreDto implements MoySkladDtoInterface
{
    /**
     * @param array<string, mixed> $addressFull
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $store
     * @param array<string, mixed> $group
     * @param array<string, mixed> $owner
     * @param array<string, mixed> $priceType
     * @param array<string, mixed> $environment
     * @param array<string, mixed> $state
     * @param array<int, string> $createAgentsTags
     * @param array<int, string> $filterAgentsTags
     * @param array<string, mixed> $createOrderWithState
     * @param array<int, array<string, mixed>> $customerOrderStates
     * @param array<int, array<string, mixed>> $lastOperationNames
     * @param array<string, mixed> $masterRetailStores
     * @param array<string, mixed> $orderToState
     * @param array<string, mixed> $productFolders
     * @param array<string, mixed> $receiptTemplate
     * @param array<string, mixed> $acquire
     * @param array<string, mixed> $cashiers
     * @param array<string, mixed> $qrAcquire
     * @param array<string, mixed> $additionalProperties
     */
    public function __construct(
        public ?MetaDto $meta = null,
        public ?string $id = null,
        public ?string $accountId = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?bool $active = null,
        public ?bool $archived = null,
        public ?bool $shared = null,
        public ?string $address = null,
        public array $addressFull = [],
        public ?string $externalCode = null,
        public ?string $updated = null,
        public array $organization = [],
        public array $store = [],
        public array $group = [],
        public array $owner = [],
        public array $priceType = [],
        public array $environment = [],
        public array $state = [],
        public ?string $fiscalType = null,
        public ?string $defaultTaxSystem = null,
        public ?string $orderTaxSystem = null,
        public ?string $minionToMasterType = null,
        public ?string $tobaccoMrcControlType = null,
        public ?string $markingSellingMode = null,
        public ?string $marksCheckMode = null,
        public ?string $priorityOfdSend = null,
        public ?bool $allowCreateProducts = null,
        public ?bool $allowCustomPrice = null,
        public ?bool $allowDeleteReceiptPositions = null,
        public ?bool $allowSellTobaccoWithoutMRC = null,
        public ?bool $authTokenAttached = null,
        public ?bool $controlCashierChoice = null,
        public ?bool $controlShippingStock = null,
        public ?bool $createCashInOnRetailShiftClosing = null,
        public ?bool $createPaymentInOnRetailShiftClosing = null,
        public array $createAgentsTags = [],
        public array $filterAgentsTags = [],
        public array $createOrderWithState = [],
        public array $customerOrderStates = [],
        public ?bool $discountEnable = null,
        public ?int $discountMaxPercent = null,
        public ?bool $enableReturnsWithNoReason = null,
        public ?bool $issueOrders = null,
        public array $lastOperationNames = [],
        public array $masterRetailStores = [],
        public ?bool $ofdEnabled = null,
        public ?bool $onlyInStock = null,
        public array $orderToState = [],
        public ?bool $printAlways = null,
        public array $productFolders = [],
        public array $receiptTemplate = [],
        public ?bool $requiredFio = null,
        public ?bool $requiredPhone = null,
        public ?bool $requiredEmail = null,
        public ?bool $requiredBirthdate = null,
        public ?bool $requiredSex = null,
        public ?bool $requiredDiscountCardNumber = null,
        public ?bool $reservePrepaidGoods = null,
        public ?bool $returnFromClosedShiftEnabled = null,
        public ?bool $sellReserves = null,
        public ?bool $sendMarksForCheck = null,
        public ?bool $sendMarksToChestnyZnakOnCloud = null,
        public ?bool $syncAgents = null,
        public ?bool $showBeerOnTap = null,
        public ?bool $qrPayEnabled = null,
        public ?float $bankPercent = null,
        public ?float $qrBankPercent = null,
        public ?string $demandPrefix = null,
        public ?string $qrTerminalId = null,
        public ?string $idQR = null,
        public array $acquire = [],
        public array $cashiers = [],
        public array $qrAcquire = [],
        private array $additionalProperties = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new static(
            meta: isset($data['meta']) && is_array($data['meta']) ? MetaDto::fromArray($data['meta']) : null,
            id: self::stringOrNull($data, 'id'),
            accountId: self::stringOrNull($data, 'accountId'),
            name: self::stringOrNull($data, 'name'),
            description: self::stringOrNull($data, 'description'),
            active: self::boolOrNull($data, 'active'),
            archived: self::boolOrNull($data, 'archived'),
            shared: self::boolOrNull($data, 'shared'),
            address: self::stringOrNull($data, 'address'),
            addressFull: self::arrayValue($data, 'addressFull'),
            externalCode: self::stringOrNull($data, 'externalCode'),
            updated: self::stringOrNull($data, 'updated'),
            organization: self::arrayValue($data, 'organization'),
            store: self::arrayValue($data, 'store'),
            group: self::arrayValue($data, 'group'),
            owner: self::arrayValue($data, 'owner'),
            priceType: self::arrayValue($data, 'priceType'),
            environment: self::arrayValue($data, 'environment'),
            state: self::arrayValue($data, 'state'),
            fiscalType: self::stringOrNull($data, 'fiscalType'),
            defaultTaxSystem: self::stringOrNull($data, 'defaultTaxSystem'),
            orderTaxSystem: self::stringOrNull($data, 'orderTaxSystem'),
            minionToMasterType: self::stringOrNull($data, 'minionToMasterType'),
            tobaccoMrcControlType: self::stringOrNull($data, 'tobaccoMrcControlType'),
            markingSellingMode: self::stringOrNull($data, 'markingSellingMode'),
            marksCheckMode: self::stringOrNull($data, 'marksCheckMode'),
            priorityOfdSend: self::stringOrNull($data, 'priorityOfdSend'),
            allowCreateProducts: self::boolOrNull($data, 'allowCreateProducts'),
            allowCustomPrice: self::boolOrNull($data, 'allowCustomPrice'),
            allowDeleteReceiptPositions: self::boolOrNull($data, 'allowDeleteReceiptPositions'),
            allowSellTobaccoWithoutMRC: self::boolOrNull($data, 'allowSellTobaccoWithoutMRC'),
            authTokenAttached: self::boolOrNull($data, 'authTokenAttached'),
            controlCashierChoice: self::boolOrNull($data, 'controlCashierChoice'),
            controlShippingStock: self::boolOrNull($data, 'controlShippingStock'),
            createCashInOnRetailShiftClosing: self::boolOrNull($data, 'createCashInOnRetailShiftClosing'),
            createPaymentInOnRetailShiftClosing: self::boolOrNull($data, 'createPaymentInOnRetailShiftClosing'),
            createAgentsTags: self::stringList($data, 'createAgentsTags'),
            filterAgentsTags: self::stringList($data, 'filterAgentsTags'),
            createOrderWithState: self::arrayValue($data, 'createOrderWithState'),
            customerOrderStates: self::arrayList($data, 'customerOrderStates'),
            discountEnable: self::boolOrNull($data, 'discountEnable'),
            discountMaxPercent: self::intOrNull($data, 'discountMaxPercent'),
            enableReturnsWithNoReason: self::boolOrNull($data, 'enableReturnsWithNoReason'),
            issueOrders: self::boolOrNull($data, 'issueOrders'),
            lastOperationNames: self::arrayList($data, 'lastOperationNames'),
            masterRetailStores: self::arrayValue($data, 'masterRetailStores'),
            ofdEnabled: self::boolOrNull($data, 'ofdEnabled'),
            onlyInStock: self::boolOrNull($data, 'onlyInStock'),
            orderToState: self::arrayValue($data, 'orderToState'),
            printAlways: self::boolOrNull($data, 'printAlways'),
            productFolders: self::arrayValue($data, 'productFolders'),
            receiptTemplate: self::arrayValue($data, 'receiptTemplate'),
            requiredFio: self::boolOrNull($data, 'requiredFio'),
            requiredPhone: self::boolOrNull($data, 'requiredPhone'),
            requiredEmail: self::boolOrNull($data, 'requiredEmail'),
            requiredBirthdate: self::boolOrNull($data, 'requiredBirthdate'),
            requiredSex: self::boolOrNull($data, 'requiredSex'),
            requiredDiscountCardNumber: self::boolOrNull($data, 'requiredDiscountCardNumber'),
            reservePrepaidGoods: self::boolOrNull($data, 'reservePrepaidGoods'),
            returnFromClosedShiftEnabled: self::boolOrNull($data, 'returnFromClosedShiftEnabled'),
            sellReserves: self::boolOrNull($data, 'sellReserves'),
            sendMarksForCheck: self::boolOrNull($data, 'sendMarksForCheck'),
            sendMarksToChestnyZnakOnCloud: self::boolOrNull($data, 'sendMarksToChestnyZnakOnCloud'),
            syncAgents: self::boolOrNull($data, 'syncAgents'),
            showBeerOnTap: self::boolOrNull($data, 'showBeerOnTap'),
            qrPayEnabled: self::boolOrNull($data, 'qrPayEnabled'),
            bankPercent: self::floatOrNull($data, 'bankPercent'),
            qrBankPercent: self::floatOrNull($data, 'qrBankPercent'),
            demandPrefix: self::stringOrNull($data, 'demandPrefix'),
            qrTerminalId: self::stringOrNull($data, 'qrTerminalId'),
            idQR: self::stringOrNull($data, 'idQR'),
            acquire: self::arrayValue($data, 'acquire'),
            cashiers: self::arrayValue($data, 'cashiers'),
            qrAcquire: self::arrayValue($data, 'qrAcquire'),
            additionalProperties: array_diff_key($data, array_flip(self::keys())),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_merge($this->additionalProperties, [
            'meta' => $this->meta?->toArray(),
            'id' => $this->id,
            'accountId' => $this->accountId,
            'name' => $this->name,
            'description' => $this->description,
            'active' => $this->active,
            'archived' => $this->archived,
            'shared' => $this->shared,
            'address' => $this->address,
            'addressFull' => $this->addressFull,
            'externalCode' => $this->externalCode,
            'updated' => $this->updated,
            'organization' => $this->organization,
            'store' => $this->store,
            'group' => $this->group,
            'owner' => $this->owner,
            'priceType' => $this->priceType,
            'environment' => $this->environment,
            'state' => $this->state,
            'fiscalType' => $this->fiscalType,
            'defaultTaxSystem' => $this->defaultTaxSystem,
            'orderTaxSystem' => $this->orderTaxSystem,
            'minionToMasterType' => $this->minionToMasterType,
            'tobaccoMrcControlType' => $this->tobaccoMrcControlType,
            'markingSellingMode' => $this->markingSellingMode,
            'marksCheckMode' => $this->marksCheckMode,
            'priorityOfdSend' => $this->priorityOfdSend,
            'allowCreateProducts' => $this->allowCreateProducts,
            'allowCustomPrice' => $this->allowCustomPrice,
            'allowDeleteReceiptPositions' => $this->allowDeleteReceiptPositions,
            'allowSellTobaccoWithoutMRC' => $this->allowSellTobaccoWithoutMRC,
            'authTokenAttached' => $this->authTokenAttached,
            'controlCashierChoice' => $this->controlCashierChoice,
            'controlShippingStock' => $this->controlShippingStock,
            'createCashInOnRetailShiftClosing' => $this->createCashInOnRetailShiftClosing,
            'createPaymentInOnRetailShiftClosing' => $this->createPaymentInOnRetailShiftClosing,
            'createAgentsTags' => $this->createAgentsTags,
            'filterAgentsTags' => $this->filterAgentsTags,
            'createOrderWithState' => $this->createOrderWithState,
            'customerOrderStates' => $this->customerOrderStates,
            'discountEnable' => $this->discountEnable,
            'discountMaxPercent' => $this->discountMaxPercent,
            'enableReturnsWithNoReason' => $this->enableReturnsWithNoReason,
            'issueOrders' => $this->issueOrders,
            'lastOperationNames' => $this->lastOperationNames,
            'masterRetailStores' => $this->masterRetailStores,
            'ofdEnabled' => $this->ofdEnabled,
            'onlyInStock' => $this->onlyInStock,
            'orderToState' => $this->orderToState,
            'printAlways' => $this->printAlways,
            'productFolders' => $this->productFolders,
            'receiptTemplate' => $this->receiptTemplate,
            'requiredFio' => $this->requiredFio,
            'requiredPhone' => $this->requiredPhone,
            'requiredEmail' => $this->requiredEmail,
            'requiredBirthdate' => $this->requiredBirthdate,
            'requiredSex' => $this->requiredSex,
            'requiredDiscountCardNumber' => $this->requiredDiscountCardNumber,
            'reservePrepaidGoods' => $this->reservePrepaidGoods,
            'returnFromClosedShiftEnabled' => $this->returnFromClosedShiftEnabled,
            'sellReserves' => $this->sellReserves,
            'sendMarksForCheck' => $this->sendMarksForCheck,
            'sendMarksToChestnyZnakOnCloud' => $this->sendMarksToChestnyZnakOnCloud,
            'syncAgents' => $this->syncAgents,
            'showBeerOnTap' => $this->showBeerOnTap,
            'qrPayEnabled' => $this->qrPayEnabled,
            'bankPercent' => $this->bankPercent,
            'qrBankPercent' => $this->qrBankPercent,
            'demandPrefix' => $this->demandPrefix,
            'qrTerminalId' => $this->qrTerminalId,
            'idQR' => $this->idQR,
            'acquire' => $this->acquire,
            'cashiers' => $this->cashiers,
            'qrAcquire' => $this->qrAcquire,
        ]), static fn (mixed $value): bool => $value !== null && $value !== []);
    }

    /**
     * @return array<int, string>
     */
    private static function keys(): array
    {
        return [
            'meta', 'id', 'accountId', 'name', 'description', 'active', 'archived', 'shared',
            'address', 'addressFull', 'externalCode', 'updated', 'organization', 'store', 'group',
            'owner', 'priceType', 'environment', 'state', 'fiscalType', 'defaultTaxSystem',
            'orderTaxSystem', 'minionToMasterType', 'tobaccoMrcControlType', 'markingSellingMode',
            'marksCheckMode', 'priorityOfdSend', 'allowCreateProducts', 'allowCustomPrice',
            'allowDeleteReceiptPositions', 'allowSellTobaccoWithoutMRC', 'authTokenAttached',
            'controlCashierChoice', 'controlShippingStock', 'createCashInOnRetailShiftClosing',
            'createPaymentInOnRetailShiftClosing', 'createAgentsTags', 'filterAgentsTags',
            'createOrderWithState', 'customerOrderStates', 'discountEnable', 'discountMaxPercent',
            'enableReturnsWithNoReason', 'issueOrders', 'lastOperationNames', 'masterRetailStores',
            'ofdEnabled', 'onlyInStock', 'orderToState', 'printAlways', 'productFolders',
            'receiptTemplate', 'requiredFio', 'requiredPhone', 'requiredEmail', 'requiredBirthdate',
            'requiredSex', 'requiredDiscountCardNumber', 'reservePrepaidGoods',
            'returnFromClosedShiftEnabled', 'sellReserves', 'sendMarksForCheck',
            'sendMarksToChestnyZnakOnCloud', 'syncAgents', 'showBeerOnTap', 'qrPayEnabled',
            'bankPercent', 'qrBankPercent', 'demandPrefix', 'qrTerminalId', 'idQR', 'acquire',
            'cashiers', 'qrAcquire',
        ];
    }

    private static function stringOrNull(array $data, string $key): ?string
    {
        return isset($data[$key]) ? (string) $data[$key] : null;
    }

    private static function boolOrNull(array $data, string $key): ?bool
    {
        return isset($data[$key]) ? (bool) $data[$key] : null;
    }

    private static function intOrNull(array $data, string $key): ?int
    {
        return isset($data[$key]) ? (int) $data[$key] : null;
    }

    private static function floatOrNull(array $data, string $key): ?float
    {
        return isset($data[$key]) ? (float) $data[$key] : null;
    }

    /**
     * @return array<string, mixed>
     */
    private static function arrayValue(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function arrayList(array $data, string $key): array
    {
        return isset($data[$key]) && is_array($data[$key]) ? array_values($data[$key]) : [];
    }

    /**
     * @return array<int, string>
     */
    private static function stringList(array $data, string $key): array
    {
        if (! isset($data[$key]) || ! is_array($data[$key])) {
            return [];
        }

        return array_values(array_map(static fn (mixed $value): string => (string) $value, $data[$key]));
    }
}
