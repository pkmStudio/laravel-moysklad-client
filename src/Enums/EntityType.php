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
