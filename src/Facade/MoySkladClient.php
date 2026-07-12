<?php

declare(strict_types=1);

namespace PkmStudio\MoySkladClient\Facade;

use Illuminate\Support\Facades\Facade;
use PkmStudio\MoySkladClient\Endpoints\BundleEndpoint;
use PkmStudio\MoySkladClient\Endpoints\CounterpartyEndpoint;
use PkmStudio\MoySkladClient\Endpoints\CustomerOrderEndpoint;
use PkmStudio\MoySkladClient\Endpoints\ProductEndpoint;
use PkmStudio\MoySkladClient\Endpoints\ProductFolderEndpoint;
use PkmStudio\MoySkladClient\MoySkladClientSdk;

/**
 * Фасад для доступа к endpoint-объектам пакета `pkmstudio/moysklad-client`.
 *
 * @method static CustomerOrderEndpoint customerOrders()
 * @method static ProductEndpoint products()
 * @method static BundleEndpoint bundles()
 * @method static ProductFolderEndpoint productFolders()
 * @method static CounterpartyEndpoint counterparties()
 *
 * @see MoySkladClientSdk
 */
class MoySkladClient extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return MoySkladClientSdk::class;
    }
}
