<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Enums;

/**
 * Типы сущностей МойСклад JSON API.
 *
 * Используются при формировании endpoint и meta-ссылок.
 */
enum EntityType: string
{
    case Assortment = 'assortment';
    case Product = 'product';
    case Bundle = 'bundle';
    case BonusProgram = 'bonusprogram';
    case BonusTransaction = 'bonustransaction';
    case Discount = 'discount';
    case Webhook = 'webhook';
    case WebhookStock = 'webhookstock';
    case TaxRate = 'taxrate';
    case SalesChannel = 'saleschannel';
    case ExpenseItem = 'expenseitem';
    case SalePlatform = 'saleplatform';
    case Consignment = 'consignment';
    case Contract = 'contract';
    case Employee = 'employee';
    case ProcessingPlan = 'processingplan';
    case ProcessingPlanFolder = 'processingplanfolder';
    case ProcessingProcess = 'processingprocess';
    case ProcessingStage = 'processingstage';
    case Project = 'project';
    case PersonalDiscount = 'personaldiscount';
    case AccumulationDiscount = 'accumulationdiscount';
    case SpecialPriceDiscount = 'specialpricediscount';
    case CustomEntity = 'customentity';
    case ProductFolder = 'productfolder';
    case RetailStore = 'retailstore';
    case Variant = 'variant';
    case Thing = 'thing';
    case CustomerOrder = 'customerorder';
    case CashIn = 'cashin';
    case CashOut = 'cashout';
    case CommissionReportIn = 'commissionreportin';
    case CommissionReportOut = 'commissionreportout';
    case Demand = 'demand';
    case EmissionOrder = 'emissionorder';
    case Enter = 'enter';
    case FactureIn = 'facturein';
    case FactureOut = 'factureout';
    case InternalOrder = 'internalorder';
    case Inventory = 'inventory';
    case InvoiceIn = 'invoicein';
    case InvoiceOut = 'invoiceout';
    case Loss = 'loss';
    case Move = 'move';
    case PaymentIn = 'paymentin';
    case PaymentOut = 'paymentout';
    case Prepayment = 'prepayment';
    case PrepaymentReturn = 'prepaymentreturn';
    case Processing = 'processing';
    case ProcessingOrder = 'processingorder';
    case ProductionTask = 'productiontask';
    case PurchaseOrder = 'purchaseorder';
    case PurchaseReturn = 'purchasereturn';
    case RetailDemand = 'retaildemand';
    case RetailDrawerCashIn = 'retaildrawercashin';
    case RetailDrawerCashOut = 'retaildrawercashout';
    case RetailSalesReturn = 'retailsalesreturn';
    case RetailShift = 'retailshift';
    case SalesReturn = 'salesreturn';
    case Supply = 'supply';
    case Group = 'group';
    case Counterparty = 'counterparty';
    case Organization = 'organization';
    case Store = 'store';
    case Currency = 'currency';
    case Uom = 'uom';
    case Service = 'service';
    case Country = 'country';
    case Region = 'region';
    case Task = 'task';

    /**
     * Возвращает относительный endpoint сущности (`entity/{type}`).
     */
    public function endpoint(): string
    {
        return 'entity/'.$this->value;
    }
}
