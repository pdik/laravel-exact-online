<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Entities\Sync;

use Carbon\CarbonImmutable;
use Pdik\ExactOnline\Entities\Entity;

/**
 * /api/v1/{division}/sync/Manufacturing/ShopOrderPurchasePlanning (GET)
 *
 * @see https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=SyncManufacturingShopOrderPurchasePlanning
 *
 * @property int|null $Timestamp Timestamp
 * @property CarbonImmutable|null $Created Creation date
 * @property string|null $Creator User ID of creator
 * @property string|null $CreatorFullName Name of creator
 * @property int|null $Division Division code
 * @property float|null $Factor Factor
 * @property int|null $FactorType Conversion factor type between produced item and Subcontract purchase Unit
 * @property string|null $ID Primary key
 * @property CarbonImmutable|null $Modified Last modified date
 * @property string|null $Modifier User ID of modifier
 * @property string|null $ModifierFullName Name of modifier
 * @property string|null $PurchaseOrder Reference to PurchaseOrderLines
 * @property int|null $PurchaseOrderNumber Number of the purchase order
 * @property float|null $Quantity Quantity
 * @property string|null $ShopOrder Reference to ShopOrders
 * @property string|null $ShopOrderMaterialPlan Reference to ShopOrderMaterialPlans
 * @property int|null $ShopOrderNumber Unique number to indentify the shop order
 * @property string|null $ShopOrderRoutingStepPlan Reference to ShopOrderRoutingStepPlans
 */
class ManufacturingShopOrderPurchasePlanning extends Entity
{
    public const string PATH = 'sync/Manufacturing/ShopOrderPurchasePlanning';

    public const array METHODS = ['GET'];

    public const array KEY = ['Timestamp'];

    public const ?string SCOPE = 'manufacturing-shopfloor';

    public const array TYPES = [
        'Timestamp' => 'int64',
        'Created' => 'datetime',
        'Creator' => 'guid',
        'CreatorFullName' => 'string',
        'Division' => 'int',
        'Factor' => 'float',
        'FactorType' => 'int',
        'ID' => 'guid',
        'Modified' => 'datetime',
        'Modifier' => 'guid',
        'ModifierFullName' => 'string',
        'PurchaseOrder' => 'guid',
        'PurchaseOrderNumber' => 'int',
        'Quantity' => 'float',
        'ShopOrder' => 'guid',
        'ShopOrderMaterialPlan' => 'guid',
        'ShopOrderNumber' => 'int',
        'ShopOrderRoutingStepPlan' => 'guid',
    ];
}
